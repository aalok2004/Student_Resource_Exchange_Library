<?php
require_once 'includes/functions.php';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    csrf_check();
    $uid = (int)$_SESSION['user_id'];
    $action = $_POST['action'] ?? '';
 
    if ($action === 'new') {
        $title = trim($_POST['title'] ?? '');
        $desc = trim($_POST['description'] ?? '');
        $subject = $_POST['subject'] ?? '';
        if (strlen($title) < 5 || strlen($desc) < 10 || !in_array($subject, SUBJECTS, true)) {
            flash('error', 'Fill in a title (5+ characters), a description (10+ characters) and a subject.');
        } else {
            db()->prepare('INSERT INTO requests (user_id, title, description, subject) VALUES (?,?,?,?)')
                ->execute([$uid, $title, mb_substr($desc, 0, 500), $subject]);
            flash('success', 'Request posted. Classmates can now answer it.');
        }
    } elseif ($action === 'fulfil') {
        $reqId = (int)($_POST['request_id'] ?? 0);
        $resId = (int)($_POST['resource_id'] ?? 0);
        $req = db()->prepare('SELECT * FROM requests WHERE id = ? AND status = "Open"');
        $req->execute([$reqId]);
        $req = $req->fetch();
        $own = db()->prepare('SELECT id FROM resources WHERE id = ? AND user_id = ?');
        $own->execute([$resId, $uid]);
 
        if (!$req) {
            flash('error', 'This request is no longer open.');
        } elseif ((int)$req['user_id'] === $uid) {
            flash('error', 'You cannot answer your own request.');
        } elseif (!$own->fetch()) {
            flash('error', 'Pick one of your own shared resources to answer with.');
        } else {
            db()->prepare('UPDATE requests SET status = "Fulfilled", fulfilled_resource_id = ? WHERE id = ?')->execute([$resId, $reqId]);
            add_points($uid, POINTS_FULFIL);
            flash('success', 'Request answered. You earned ' . POINTS_FULFIL . ' points!');
        }
    }
    redirect('requests.php');
}
 
$filter = $_GET['status'] ?? 'Open';
if (!in_array($filter, ['Open', 'Fulfilled', 'All'], true)) $filter = 'Open';
 
$sql = 'SELECT q.*, u.name AS requester, r.title AS res_title
        FROM requests q JOIN users u ON u.id = q.user_id
        LEFT JOIN resources r ON r.id = q.fulfilled_resource_id';
$params = [];
if ($filter !== 'All') { $sql .= ' WHERE q.status = ?'; $params[] = $filter; }
$sql .= ' ORDER BY q.created_at DESC, q.id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();
 
$myResources = [];
if (is_logged_in()) {
    $m = db()->prepare('SELECT id, title FROM resources WHERE user_id = ? ORDER BY title');
    $m->execute([$_SESSION['user_id']]);
    $myResources = $m->fetchAll();
}
 
$pageTitle = 'Request board';
require 'includes/header.php';
?>
<h1>Request board</h1>
<p class="muted">Can't find something? Ask for it. If you have it, answer a request with one of your shared resources.</p>
 
<div class="two-col">
    <section>
        <div class="tabs">
            <?php foreach (['Open', 'Fulfilled', 'All'] as $t): ?>
                <a href="requests.php?status=<?= $t ?>" class="<?= $filter === $t ? 'active' : '' ?>"><?= $t ?></a>
            <?php endforeach; ?>
        </div>
 
        <?php if (!$requests): ?><p class="empty">No <?= strtolower($filter) ?> requests right now.</p><?php endif; ?>
        <?php foreach ($requests as $q): ?>
            <article class="card request-card">
                <div class="card-top">
                    <span class="tag <?= $q['status'] === 'Open' ? 'tag-open' : 'tag-done' ?>"><?= e($q['status']) ?></span>
                    <span class="muted small"><?= e($q['subject']) ?></span>
                </div>
                <h3><?= e($q['title']) ?></h3>
                <p><?= e($q['description']) ?></p>
                <p class="muted small">Asked by <?= e($q['requester']) ?> &middot; <?= time_ago($q['created_at']) ?></p>
 
                <?php if ($q['status'] === 'Fulfilled' && $q['fulfilled_resource_id']): ?>
                    <p class="answered">Answered with <a href="resource.php?id=<?= (int)$q['fulfilled_resource_id'] ?>"><?= e($q['res_title']) ?></a></p>
                <?php elseif ($q['status'] === 'Open' && is_logged_in() && (int)$q['user_id'] !== (int)$_SESSION['user_id']): ?>
                    <?php if ($myResources): ?>
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="fulfil">
                            <input type="hidden" name="request_id" value="<?= (int)$q['id'] ?>">
                            <select name="resource_id" aria-label="Your resource">
                                <?php foreach ($myResources as $mr): ?><option value="<?= (int)$mr['id'] ?>"><?= e($mr['title']) ?></option><?php endforeach; ?>
                            </select>
                            <button class="btn btn-accent btn-small" type="submit">I have this</button>
                        </form>
                    <?php else: ?>
                        <p class="muted small"><a href="upload.php">Share a resource</a> first, then you can answer this request.</p>
                    <?php endif; ?>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>
 
    <aside>
        <div class="panel">
            <h2>Ask for a resource</h2>
            <?php if (is_logged_in()): ?>
                <form method="post" id="requestForm" novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="new">
                    <label>What do you need?
                        <input type="text" name="title" maxlength="150" placeholder="e.g. Computer Networks unit 4 notes" required>
                    </label>
                    <label>Subject
                        <select name="subject"><?php foreach (SUBJECTS as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select>
                    </label>
                    <label>Details
                        <textarea name="description" rows="3" maxlength="500" placeholder="Which topics, year or syllabus?" required></textarea>
                    </label>
                    <p class="form-error" id="formError" role="alert"></p>
                    <button class="btn btn-primary btn-block" type="submit">Post request</button>
                </form>
            <?php else: ?>
                <p class="muted"><a href="login.php">Log in</a> to post a request.</p>
            <?php endif; ?>
        </div>
    </aside>
</div>
<?php require 'includes/footer.php'; ?>
