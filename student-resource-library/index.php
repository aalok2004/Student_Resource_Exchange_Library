<?php
require_once 'includes/functions.php';
$pageTitle = 'Home';
 
$stats = db()->query('SELECT
    (SELECT COUNT(*) FROM resources) AS resources,
    (SELECT COUNT(*) FROM users) AS members,
    (SELECT COALESCE(SUM(downloads),0) FROM resources) AS downloads,
    (SELECT COUNT(*) FROM requests WHERE status = "Fulfilled") AS fulfilled')->fetch();
 
$latest = db()->query(resource_select() . ' GROUP BY r.id ORDER BY r.created_at DESC, r.id DESC LIMIT 6')->fetchAll();
$top = db()->query('SELECT u.name, u.branch, u.semester, u.points,
                           (SELECT COUNT(*) FROM resources WHERE user_id = u.id) AS uploads
                    FROM users u ORDER BY u.points DESC, u.name LIMIT 5')->fetchAll();
 
require 'includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <h1>Notes, papers and lab files, shared by the students who just used them.</h1>
        <p>Upload what helped you, download what you need and request anything that is missing. Every contribution earns points on the class leaderboard.</p>
        <form class="search-bar" action="browse.php" method="get">
            <input type="search" name="q" placeholder="Search by title, subject or type..." aria-label="Search resources">
            <button class="btn btn-accent" type="submit">Search library</button>
        </form>
    </div>
    <dl class="hero-stats">
        <div><dt>Resources</dt><dd><?= (int)$stats['resources'] ?></dd></div>
        <div><dt>Members</dt><dd><?= (int)$stats['members'] ?></dd></div>
        <div><dt>Downloads</dt><dd><?= (int)$stats['downloads'] ?></dd></div>
        <div><dt>Requests met</dt><dd><?= (int)$stats['fulfilled'] ?></dd></div>
    </dl>
</section>
 
<div class="two-col">
    <section>
        <div class="section-head">
            <h2>Recently shared</h2>
            <a href="browse.php">See the full library</a>
        </div>
        <?php if (!$latest): ?>
            <p class="empty">Nothing here yet. <a href="upload.php">Share the first resource</a>.</p>
        <?php else: ?>
            <div class="grid">
                <?php foreach ($latest as $r) { include 'includes/card.php'; } ?>
            </div>
        <?php endif; ?>
    </section>
 
    <aside>
        <div class="panel">
            <h2>Top contributors</h2>
            <ol class="leaderboard">
                <?php foreach ($top as $t): ?>
                    <li>
                        <span class="avatar"><?= e(initials($t['name'])) ?></span>
                        <span class="lb-name"><?= e($t['name']) ?><small><?= e($t['branch']) ?> &middot; Sem <?= (int)$t['semester'] ?> &middot; <?= (int)$t['uploads'] ?> shared</small></span>
                        <span class="lb-points"><?= (int)$t['points'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
        <div class="panel">
            <h2>How points work</h2>
            <ul class="plain">
                <li>Share a resource: <strong>+<?= POINTS_UPLOAD ?></strong></li>
                <li>Answer a request: <strong>+<?= POINTS_FULFIL ?></strong></li>
                <li>Leave a helpful comment: <strong>+<?= POINTS_COMMENT ?></strong></li>
            </ul>
        </div>
    </aside>
</div>
<?php require 'includes/footer.php'; ?>
