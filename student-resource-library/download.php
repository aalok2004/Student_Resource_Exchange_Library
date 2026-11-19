<?php
require_once 'includes/functions.php';
require_login();
 
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT id, file_name, file_path, external_link FROM resources WHERE id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch();
if (!$r) {
    http_response_code(404);
    die('Resource not found.');
}
 
db()->prepare('UPDATE resources SET downloads = downloads + 1 WHERE id = ?')->execute([$id]);
 
if (!empty($r['file_path'])) {
    $path = UPLOAD_DIR . basename($r['file_path']);   // basename() blocks path traversal
    if (!is_file($path)) {
        flash('error', 'The file is missing on the server.');
        redirect('resource.php?id=' . $id);
    }
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . str_replace('"', '', $r['file_name']) . '"');
    header('Content-Length: ' . filesize($path));
    header('X-Content-Type-Options: nosniff');
    readfile($path);
    exit;
}
 
redirect($r['external_link']);
