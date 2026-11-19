<?php
require_once __DIR__ . '/functions.php';
$me = current_user();
$page = basename($_SERVER['SCRIPT_NAME']);
function nav_link(string $file, string $label, string $page): string
{
    $active = ($page === $file) ? ' class="active"' : '';
    return '<a href="' . $file . '"' . $active . '>' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Home') ?> | <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php">
            <span class="brand-mark">SR</span>
            <span class="brand-text">Resource Exchange<small>Student Library</small></span>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>
        <nav class="main-nav" id="mainNav">
            <?= nav_link('index.php', 'Home', $page) ?>
            <?= nav_link('browse.php', 'Browse', $page) ?>
            <?= nav_link('requests.php', 'Requests', $page) ?>
            <?php if ($me): ?>
                <?= nav_link('upload.php', 'Share a resource', $page) ?>
                <?= nav_link('dashboard.php', 'My dashboard', $page) ?>
                <span class="points-chip" title="Your contribution points"><?= (int)$me['points'] ?> pts</span>
                <a href="logout.php" class="btn btn-small btn-outline-light">Log out</a>
            <?php else: ?>
                <?= nav_link('login.php', 'Log in', $page) ?>
                <a href="register.php" class="btn btn-small btn-accent">Join the library</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
 
<main class="container page-body">
<?php foreach (get_flashes() as $f): ?>
    <div class="flash flash-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
<?php endforeach; ?>
