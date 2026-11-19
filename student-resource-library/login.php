<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
 
$error = '';
$email = '';
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
 
    $stmt = db()->prepare('SELECT id, password FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
 
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        flash('success', 'You are logged in.');
        redirect('dashboard.php');
    }
    $error = 'Email or password is incorrect.';
}
 
$pageTitle = 'Log in';
require 'includes/header.php';
?>
<section class="auth-card">
    <h1>Log in</h1>
    <p class="muted">Use the email you registered with.</p>
 
    <?php if ($error): ?><div class="flash flash-error"><?= e($error) ?></div><?php endif; ?>
 
    <form method="post" id="loginForm" novalidate>
        <?= csrf_field() ?>
        <label>Email
            <input type="email" name="email" value="<?= e($email) ?>" required autofocus>
        </label>
        <label>Password
            <input type="password" name="password" required>
        </label>
        <p class="form-error" id="formError" role="alert"></p>
        <button class="btn btn-primary btn-block" type="submit">Log in</button>
    </form>
    <p class="auth-alt">New here? <a href="register.php">Create an account</a></p>
    <p class="muted small">Demo account: <code>aman@example.com</code> / <code>password123</code></p>
</section>
<?php require 'includes/footer.php'; ?>
