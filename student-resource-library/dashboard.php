<?php
require_once 'includes/functions.php';
require_login();
$uid = (int)$_SESSION['user_id'];
 
// ----- Delete one of my own resources -----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_check();
    $rid = (int)($_POST['resource_id'] ?? 0);
    $s = db()->prepare('SELECT file_path FROM resources WHERE id = ? AND user_id = ?');
    $s->execute([$rid, $uid]);
    $row = $s->fetch();
    if ($row) {
        if (!empty($row['file_path']) && is_file(UPLOAD_DIR . basename($row['file_path']))) {
            unlink(UPLOAD_DIR . basename($row['file_path']));
        }
        db()->prepare('DELETE FROM resources WHERE id = ? AND user_id = ?')->execute([$rid, $uid]);
        flash('success', 'Resource deleted.');
    } else {
        flash('error', 'You can only delete your own resources.');
    }
    redirect('dashboard.php');
}
 
$me = current_user();
$mine = db()->prepare(resource_select() . ' WHERE r.user_id = ? GROUP BY r.id ORDER BY r.created_at DESC, r.id DESC');
$mine->execute([$uid]);
$mine = $mine->fetchAll();
 
$received = array_sum(array_column($mine, 'downloads'));
 
$reqs = db()->prepare('SELECT title, status, created_at FROM requests WHERE user_id = ? ORDER BY created_at DESC, id DESC');
$reqs->execute([$uid]);
$reqs = $reqs->fetchAll();
 
$pageTitle = 'My dashboard';
require 'includes/header.php';
?>
<h1>Hello, <?= e(explode(' ', $me['name'])[0]) ?></h1>
<p class="muted"><?= e($me['enrollment_no']) ?> &middot; <?= e($me['branch']) ?> &middot; Semester <?= (int)$me['semester'] ?></p>
 
<dl class="stat-row">
    <div><dt>Contribution points</dt><dd><?= (int)$me['points'] ?></dd></div>
    <div><dt>Resources shared</dt><dd><?= count($mine) ?></dd></div>
    <div><dt>Downloads received</dt><dd><?= (int)$received ?></dd></div>
    <div><dt>My requests</dt><dd><?= count($reqs) ?></dd></div>
</dl>
 
<div class="section-head"><h2>My shared resources</h2><a class="btn btn-primary btn-small" href="upload.php">Share a resource</a></div>
<?php if (!$mine): ?>
    <p class="empty">You have not shared anything yet. Your first upload earns <?= POINTS_UPLOAD ?> points.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead><tr><th>Title</th><th>Subject</th><th>Type</th><th>Rating</th><th>Downloads</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($mine as $r): ?>
                <tr>
                    <td><a href="resource.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></td>
                    <td><?= e($r['subject']) ?></td>
                    <td><?= e($r['type']) ?></td>
                    <td><?= $r['rating_count'] > 0 ? number_format((float)$r['avg_rating'], 1) . ' / 5' : '-' ?></td>
                    <td><?= (int)$r['downloads'] ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this resource permanently?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="resource_id" value="<?= (int)$r['id'] ?>">
                            <button class="btn btn-danger btn-small" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
 
<div class="section-head"><h2>My requests</h2><a href="requests.php">Open request board</a></div>
<?php if (!$reqs): ?>
    <p class="empty">No requests yet. <a href="requests.php">Ask for something you cannot find</a>.</p>
<?php else: ?>
    <ul class="plain request-list">
        <?php foreach ($reqs as $q): ?>
            <li><span class="tag <?= $q['status'] === 'Open' ? 'tag-open' : 'tag-done' ?>"><?= e($q['status']) ?></span>
                <?= e($q['title']) ?> <span class="muted small"><?= time_ago($q['created_at']) ?></span></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
