<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
 
$errors = [];
$old = ['name' => '', 'enrollment_no' => '', 'email' => '', 'branch' => 'CSE', 'semester' => '5'];
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['name']          = trim($_POST['name'] ?? '');
    $old['enrollment_no'] = strtoupper(trim($_POST['enrollment_no'] ?? ''));
    $old['email']         = strtolower(trim($_POST['email'] ?? ''));
    $old['branch']        = trim($_POST['branch'] ?? 'CSE');
    $old['semester']      = (int)($_POST['semester'] ?? 5);
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';
 
    if (strlen($old['name']) < 3)                                   $errors[] = 'Enter your full name (at least 3 characters).';
    if (!preg_match('/^[A-Z0-9]{8,15}$/', $old['enrollment_no']))   $errors[] = 'Enter a valid enrollment number, for example 0832CS241049.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))          $errors[] = 'Enter a valid email address.';
    if ($old['semester'] < 1 || $old['semester'] > 8)               $errors[] = 'Choose a semester between 1 and 8.';
    if (strlen($password) < 6)                                      $errors[] = 'Password must have at least 6 characters.';
    if ($password !== $confirm)                                     $errors[] = 'The two passwords do not match.';
 
    if (!$errors) {
        $check = db()->prepare('SELECT id FROM users WHERE email = ? OR enrollment_no = ?');
        $check->execute([$old['email'], $old['enrollment_no']]);
        if ($check->fetch()) {
            $errors[] = 'An account with this email or enrollment number already exists.';
        }
    }
 
    if (!$errors) {
        $stmt = db()->prepare('INSERT INTO users (name, enrollment_no, email, password, branch, semester) VALUES (?,?,?,?,?,?)');
        $stmt->execute([
            $old['name'], $old['enrollment_no'], $old['email'],
            password_hash($password, PASSWORD_DEFAULT), $old['branch'], $old['semester'],
        ]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)db()->lastInsertId();
        flash('success', 'Welcome to the library! Your account is ready.');
        redirect('dashboard.php');
    }
}
 
$pageTitle = 'Create account';
require 'includes/header.php';
?>
<section class="auth-card">
    <h1>Create your account</h1>
    <p class="muted">Join your classmates, share what you have and find what you need.</p>
 
    <?php if ($errors): ?>
        <div class="flash flash-error"><ul><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
 
    <form method="post" id="registerForm" novalidate>
        <?= csrf_field() ?>
        <label>Full name
            <input type="text" name="name" value="<?= e($old['name']) ?>" required>
        </label>
        <label>Enrollment number
            <input type="text" name="enrollment_no" value="<?= e($old['enrollment_no']) ?>" placeholder="0832CS241049" required>
        </label>
        <label>Email
            <input type="email" name="email" value="<?= e($old['email']) ?>" required>
        </label>
        <div class="row-2">
            <label>Branch
                <select name="branch">
                    <?php foreach (['CSE', 'IT', 'ECE', 'EE', 'ME', 'CE'] as $b): ?>
                        <option <?= $old['branch'] === $b ? 'selected' : '' ?>><?= $b ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>Semester
                <select name="semester">
                    <?php for ($s = 1; $s <= 8; $s++): ?>
                        <option value="<?= $s ?>" <?= (int)$old['semester'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                    <?php endfor; ?>
                </select>
            </label>
        </div>
        <label>Password
            <input type="password" name="password" id="password" required>
            <span class="strength" id="strength" aria-live="polite"></span>
        </label>
        <label>Confirm password
            <input type="password" name="confirm" id="confirm" required>
        </label>
        <p class="form-error" id="formError" role="alert"></p>
        <button class="btn btn-primary btn-block" type="submit">Create account</button>
    </form>
    <p class="auth-alt">Already a member? <a href="login.php">Log in</a></p>
</section>
<?php require 'includes/footer.php'; ?>
