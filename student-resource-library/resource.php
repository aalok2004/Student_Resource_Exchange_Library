<?php
require_once 'includes/functions.php';
 
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare(resource_select() . ' WHERE r.id = ? GROUP BY r.id');
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) {
    http_response_code(404);
    $pageTitle = 'Not found';
    require 'includes/header.php';
    echo '<p class="empty">This resource does not exist or was removed. <a href="browse.php">Back to the library</a>.</p>';
    require 'includes/footer.php';
    exit;
}
 
// ----- Handle rating and comment forms -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    csrf_check();
    $action = $_POST['action'] ?? '';
    $uid = (int)$_SESSION['user_id'];
 
    if ($action === 'rate') {
        $value = (int)($_POST['rating'] ?? 0);
        if ($uid === (int)$r['user_id']) {
            flash('error', 'You cannot rate your own resource.');
        } elseif ($value < 1 || $value > 5) {
            flash('error', 'Choose a rating from 1 to 5 stars.');
        } else {
            db()->prepare('INSERT INTO ratings (resource_id, user_id, rating) VALUES (?,?,?)
                           ON DUPLICATE KEY UPDATE rating = VALUES(rating)')->execute([$id, $uid, $value]);
            flash('success', 'Thanks! Your rating was saved.');
        }
    } elseif ($action === 'comment') {
        $body = trim($_POST['body'] ?? '');
        if ($body === '' || mb_strlen($body) > 500) {
            flash('error', 'Write a comment of up to 500 characters.');
        } else {
            db()->prepare('INSERT INTO comments (resource_id, user_id, body) VALUES (?,?,?)')->execute([$id, $uid, $body]);
            add_points($uid, POINTS_COMMENT);
            flash('success', 'Your comment was posted.');
        }
    }
    redirect('resource.php?id=' . $id);
}
 
$comments = db()->prepare('SELECT c.body, c.created_at, u.name FROM comments c JOIN users u ON u.id = c.user_id
                           WHERE c.resource_id = ? ORDER BY c.created_at DESC, c.id DESC');
$comments->execute([$id]);
$comments = $comments->fetchAll();
 
$myRating = 0;
if (is_logged_in()) {
    $mr = db()->prepare('SELECT rating FROM ratings WHERE resource_id = ? AND user_id = ?');
    $mr->execute([$id, $_SESSION['user_id']]);
    $myRating = (int)$mr->fetchColumn();
}
 
$pageTitle = $r['title'];
require 'includes/header.php';
?>
<p class="crumbs"><a href="browse.php">Library</a> / <?= e($r['subject']) ?></p>
 
<div class="two-col detail">
    <section>
        <span class="tag tag-<?= e(strtolower(str_replace(' ', '-', $r['type']))) ?>"><?= e($r['type']) ?></span>
        <h1><?= e($r['title']) ?></h1>
        <p class="meta">
            <?= e($r['subject']) ?> &middot; Semester <?= (int)$r['semester'] ?> &middot;
            Shared by <strong><?= e($r['uploader']) ?></strong> <?= time_ago($r['created_at']) ?>
        </p>
        <p class="detail-desc"><?= nl2br(e($r['description'])) ?></p>
 
        <div class="panel">
            <h2>Comments (<?= count($comments) ?>)</h2>
            <?php if (is_logged_in()): ?>
                <form method="post" class="comment-form" id="commentForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="comment">
                    <textarea name="body" id="commentBody" rows="3" maxlength="500" placeholder="Was it useful? Mention the unit or any tip." required></textarea>
                    <div class="form-line"><span class="muted small"><span id="commentCount">0</span>/500</span>
                        <button class="btn btn-primary btn-small" type="submit">Post comment</button></div>
                </form>
            <?php else: ?>
                <p class="muted"><a href="login.php">Log in</a> to comment.</p>
            <?php endif; ?>
            <?php if (!$comments): ?><p class="empty small">No comments yet.</p><?php endif; ?>
            <?php foreach ($comments as $c): ?>
                <div class="comment">
                    <span class="avatar"><?= e(initials($c['name'])) ?></span>
                    <div><strong><?= e($c['name']) ?></strong> <span class="muted small"><?= time_ago($c['created_at']) ?></span>
                        <p><?= nl2br(e($c['body'])) ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
 
    <aside>
        <div class="panel">
            <p class="big-rating"><?= $r['rating_count'] > 0 ? number_format((float)$r['avg_rating'], 1) : '-' ?><small> / 5</small></p>
            <p class="rating"><?= $r['rating_count'] > 0 ? stars((float)$r['avg_rating']) : '' ?>
                <small class="muted"><?= (int)$r['rating_count'] ?> rating<?= (int)$r['rating_count'] === 1 ? '' : 's' ?></small></p>
            <p class="muted small"><?= plural((int)$r['downloads'], 'download') ?></p>
 
            <?php if (is_logged_in()): ?>
                <a class="btn btn-accent btn-block" href="download.php?id=<?= (int)$r['id'] ?>">
                    <?= !empty($r['file_path']) ? 'Download file' : 'Open resource link' ?>
                </a>
                <?php if (!empty($r['file_name'])): ?><p class="muted small file-name"><?= e($r['file_name']) ?></p><?php endif; ?>
 
                <?php if ((int)$_SESSION['user_id'] !== (int)$r['user_id']): ?>
                    <form method="post" class="rate-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="rate">
                        <p class="small"><strong>Your rating</strong></p>
                        <div class="star-input" id="starInput" data-value="<?= $myRating ?>">
                            <?php for ($i = 5; $i >= 1; $i--): ?>
                                <input type="radio" name="rating" id="star<?= $i ?>" value="<?= $i ?>" <?= $myRating === $i ? 'checked' : '' ?>>
                                <label for="star<?= $i ?>" title="<?= $i ?> star<?= $i > 1 ? 's' : '' ?>">★</label>
                            <?php endfor; ?>
                        </div>
                        <button class="btn btn-outline btn-small" type="submit">Save rating</button>
                    </form>
                <?php endif; ?>
            <?php else: ?>
                <a class="btn btn-primary btn-block" href="login.php">Log in to download</a>
            <?php endif; ?>
        </div>
    </aside>
</div>
<?php require 'includes/footer.php'; ?>
