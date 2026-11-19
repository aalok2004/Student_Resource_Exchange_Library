<?php
require_once 'includes/functions.php';
require_login();
 
$errors = [];
$old = ['title' => '', 'description' => '', 'subject' => SUBJECTS[0], 'semester' => 5, 'type' => 'Notes', 'link' => ''];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['title']       = trim($_POST['title'] ?? '');
    $old['description'] = trim($_POST['description'] ?? '');
    $old['subject']     = $_POST['subject'] ?? '';
    $old['semester']    = (int)($_POST['semester'] ?? 0);
    $old['type']        = $_POST['type'] ?? '';
    $old['link']        = trim($_POST['link'] ?? '');
 
    if (strlen($old['title']) < 5 || strlen($old['title']) > 150) $errors[] = 'Title must be between 5 and 150 characters.';
    if (strlen($old['description']) < 15)                          $errors[] = 'Add a short description (at least 15 characters) so others know what is inside.';
    if (!in_array($old['subject'], SUBJECTS, true))                $errors[] = 'Choose a subject from the list.';
    if ($old['semester'] < 1 || $old['semester'] > 8)              $errors[] = 'Choose a semester between 1 and 8.';
    if (!in_array($old['type'], TYPES, true))                      $errors[] = 'Choose a resource type.';
 
    $hasFile = isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE;
    $hasLink = $old['link'] !== '';
    $storedName = null;
    $originalName = null;
 
    if (!$hasFile && !$hasLink) {
        $errors[] = 'Attach a file or paste a link to the resource.';
    }
    if ($hasLink && !filter_var($old['link'], FILTER_VALIDATE_URL)) {
        $errors[] = 'The link must be a full web address, for example https://example.com/notes.pdf';
    }
    if ($hasLink && !preg_match('#^https?://#i', $old['link'])) {
        $errors[] = 'Only http:// and https:// links are allowed.';
    }
 
    if ($hasFile && !$errors) {
        $f = $_FILES['file'];
        $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The file could not be uploaded (error code ' . (int)$f['error'] . '). Try a smaller file.';
        } elseif ($f['size'] > MAX_FILE_SIZE) {
            $errors[] = 'The file is larger than 5 MB.';
        } elseif (!in_array($ext, ALLOWED_EXT, true)) {
            $errors[] = 'This file type is not allowed. Allowed: ' . implode(', ', ALLOWED_EXT) . '.';
        } else {
            $storedName = bin2hex(random_bytes(12)) . '.' . $ext;
            $originalName = mb_substr(preg_replace('/[^\w.\- ()]/u', '_', basename($f['name'])), 0, 190);
            if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $storedName)) {
                $errors[] = 'The server could not save the file. Check that the uploads folder is writable.';
                $storedName = null;
            }
        }
    }
 
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO resources (user_id, title, description, subject, semester, type, file_name, file_path, external_link)
                               VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->execute([
            $_SESSION['user_id'], $old['title'], $old['description'], $old['subject'], $old['semester'],
            $old['type'], $originalName, $storedName, $hasLink ? $old['link'] : null,
        ]);
        $newId = (int)db()->lastInsertId();
        add_points((int)$_SESSION['user_id'], POINTS_UPLOAD);
        flash('success', 'Resource shared. You earned ' . POINTS_UPLOAD . ' points!');
        redirect('resource.php?id=' . $newId);
    }
}
 
$pageTitle = 'Share a resource';
require 'includes/header.php';
?>
<h1>Share a resource</h1>
<p class="muted">Upload a file (PDF, Word, PowerPoint, text, ZIP or image, up to 5 MB) or paste a link. You earn <?= POINTS_UPLOAD ?> points.</p>
 
<?php if ($errors): ?>
    <div class="flash flash-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
 
<form method="post" enctype="multipart/form-data" class="form-card" id="uploadForm" novalidate>
    <?= csrf_field() ?>
    <label>Title
        <input type="text" name="title" value="<?= e($old['title']) ?>" maxlength="150" placeholder="e.g. Unit 2 notes - JavaScript and DOM" required>
    </label>
    <label>Description
        <textarea name="description" rows="4" placeholder="What does it cover? Which units or years?" required><?= e($old['description']) ?></textarea>
    </label>
    <div class="row-3">
        <label>Subject
            <select name="subject"><?php foreach (SUBJECTS as $s): ?><option <?= $old['subject'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select>
        </label>
        <label>Semester
            <select name="semester"><?php for ($i = 1; $i <= 8; $i++): ?><option value="<?= $i ?>" <?= (int)$old['semester'] === $i ? 'selected' : '' ?>><?= $i ?></option><?php endfor; ?></select>
        </label>
        <label>Type
            <select name="type"><?php foreach (TYPES as $t): ?><option <?= $old['type'] === $t ? 'selected' : '' ?>><?= e($t) ?></option><?php endforeach; ?></select>
        </label>
    </div>
    <label>File
        <input type="file" name="file" id="fileInput" accept=".<?= implode(',.', ALLOWED_EXT) ?>">
        <span class="muted small" id="fileInfo">No file chosen</span>
    </label>
    <label>Or a link
        <input type="url" name="link" value="<?= e($old['link']) ?>" placeholder="https://...">
    </label>
    <p class="form-error" id="formError" role="alert"></p>
    <button class="btn btn-primary" type="submit">Share resource</button>
</form>
<?php require 'includes/footer.php'; ?>
