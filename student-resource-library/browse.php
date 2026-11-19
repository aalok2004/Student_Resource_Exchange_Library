<?php
require_once 'includes/functions.php';
$pageTitle = 'Browse library';
 
$q        = trim($_GET['q'] ?? '');
$subject  = trim($_GET['subject'] ?? '');
$semester = (int)($_GET['semester'] ?? 0);
$type     = trim($_GET['type'] ?? '');
$sort     = $_GET['sort'] ?? 'new';
$pageNo   = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 9;
 
$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(r.title LIKE ? OR r.description LIKE ? OR r.subject LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
if ($subject !== '')  { $where[] = 'r.subject = ?';  $params[] = $subject; }
if ($semester > 0)    { $where[] = 'r.semester = ?'; $params[] = $semester; }
if ($type !== '')     { $where[] = 'r.type = ?';     $params[] = $type; }
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
 
$orderBy = [
    'new'      => 'r.created_at DESC, r.id DESC',
    'popular'  => 'r.downloads DESC',
    'rating'   => 'avg_rating DESC, rating_count DESC',
][$sort] ?? 'r.created_at DESC';
 
$countStmt = db()->prepare('SELECT COUNT(*) FROM resources r' . $whereSql);
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$pages = max(1, (int)ceil($total / $perPage));
$pageNo = min($pageNo, $pages);
$offset = ($pageNo - 1) * $perPage;
 
$sql = resource_select() . $whereSql . " GROUP BY r.id ORDER BY $orderBy LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
 
function page_url(int $p): string
{
    $query = $_GET;
    $query['page'] = $p;
    return 'browse.php?' . http_build_query($query);
}
 
require 'includes/header.php';
?>
<h1>Browse the library</h1>
 
<form class="filters" method="get" id="filterForm">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search title or description" aria-label="Search">
    <select name="subject" aria-label="Subject">
        <option value="">All subjects</option>
        <?php foreach (SUBJECTS as $s): ?><option <?= $subject === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?>
    </select>
    <select name="semester" aria-label="Semester">
        <option value="0">All semesters</option>
        <?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>" <?= $semester === $i ? 'selected' : '' ?>>Semester <?= $i ?></option><?php endfor; ?>
    </select>
    <select name="type" aria-label="Type">
        <option value="">All types</option>
        <?php foreach (TYPES as $t): ?><option <?= $type === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?>
    </select>
    <select name="sort" aria-label="Sort by">
        <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Newest first</option>
        <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Most downloaded</option>
        <option value="rating" <?= $sort === 'rating' ? 'selected' : '' ?>>Best rated</option>
    </select>
    <button class="btn btn-primary" type="submit">Apply filters</button>
    <a class="btn btn-ghost" href="browse.php">Clear</a>
</form>
 
<div class="result-bar">
    <p class="muted"><span id="visibleCount"><?= count($rows) ?></span> of <?= $total ?> resource<?= $total === 1 ? '' : 's' ?> shown</p>
    <input type="search" id="liveFilter" placeholder="Quick filter on this page..." aria-label="Quick filter">
</div>
 
<?php if (!$rows): ?>
    <p class="empty">No resources match these filters. Try clearing them, or <a href="requests.php">post a request</a> so someone can help.</p>
<?php else: ?>
    <div class="grid" id="resourceGrid">
        <?php foreach ($rows as $r) { include 'includes/card.php'; } ?>
    </div>
    <p class="empty hidden" id="noLive">Nothing on this page matches your quick filter.</p>
 
    <?php if ($pages > 1): ?>
        <nav class="pager" aria-label="Pages">
            <?php if ($pageNo > 1): ?><a href="<?= e(page_url($pageNo - 1)) ?>">Previous</a><?php endif; ?>
            <?php for ($p = 1; $p <= $pages; $p++): ?>
                <a href="<?= e(page_url($p)) ?>" class="<?= $p === $pageNo ? 'current' : '' ?>"><?= $p ?></a>
            <?php endfor; ?>
            <?php if ($pageNo < $pages): ?><a href="<?= e(page_url($pageNo + 1)) ?>">Next</a><?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
