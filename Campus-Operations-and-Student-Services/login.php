<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $user['id'], 'full_name' => $user['full_name'], 'role' => $user['role']];
        header('Location: dashboard.php'); exit;
    }
    $error = 'Invalid email or password.';
}
$pageTitle = 'Login'; require 'includes/header.php';
?>
<div class="card narrow">
  <h2>Login</h2>
  <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
  <form method="post">
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button class="btn" type="submit">Login</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
