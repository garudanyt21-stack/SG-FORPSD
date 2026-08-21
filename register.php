<?php
require __DIR__ . '/config.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check($_POST['csrf'] ?? null);
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Use a valid name, email and password of at least 8 characters.';
    } else {
        try {
            $stmt = db()->prepare("INSERT INTO users(name,email,password_hash) VALUES(?,?,?)");
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Registration successful. Please log in.');
            redirect('login.php');
        } catch (PDOException $e) {
            $error = 'That email is already registered.';
        }
    }
}
include __DIR__ . '/includes/header.php';
?>
<main class="container page narrow"><div class="auth-card">
<h1>Create account</h1>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Name<input name="name" required></label>
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" minlength="8" required></label>
<button class="button" type="submit">Register</button>
</form></div></main>
<?php include __DIR__ . '/includes/footer.php'; ?>
