<?php
// Renders one resource card. Expects $r (a row from resource_select()).
$isFile = !empty($r['file_path']);
?>
<article class="card resource-card" data-search="<?= e(strtolower($r['title'] . ' ' . $r['subject'] . ' ' . $r['type'] . ' ' . $r['uploader'])) ?>">
    <div class="card-top">
        <span class="tag tag-<?= e(strtolower(str_replace(' ', '-', $r['type']))) ?>"><?= e($r['type']) ?></span>
        <span class="muted small">Sem <?= (int)$r['semester'] ?></span>
    </div>
    <h3><a href="resource.php?id=<?= (int)$r['id'] ?>"><?= e($r['title']) ?></a></h3>
    <p class="subject"><?= e($r['subject']) ?></p>
    <p class="desc"><?= e(mb_strimwidth($r['description'], 0, 110, '...')) ?></p>
    <div class="card-foot">
        <span class="rating" title="<?= number_format((float)$r['avg_rating'], 1) ?> out of 5">
            <?= $r['rating_count'] > 0 ? stars((float)$r['avg_rating']) . ' <small>(' . (int)$r['rating_count'] . ')</small>' : '<small class="muted">No ratings yet</small>' ?>
        </span>
        <span class="muted small"><?= plural((int)$r['downloads'], 'download') ?></span>
    </div>
    <p class="muted small by">Shared by <?= e($r['uploader']) ?> &middot; <?= time_ago($r['created_at']) ?></p>
</article>
