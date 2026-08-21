<?php
require __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check($_POST['csrf'] ?? null);
    $stmt = db()->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && $user['status'] === 'active' && password_verify($_POST['password'] ?? '', $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('index.php');
    }
    $error = 'Invalid email or password.';
}
include __DIR__ . '/includes/header.php';
?>
<main class="container page narrow"><div class="auth-card">
<h1>User Login</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" required></label>
<button class="button" type="submit">Login</button>
</form><p>Don't have an account? <a href="register.php">Register</a></p>
</div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
