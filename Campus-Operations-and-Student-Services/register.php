<?php
require_once 'includes/auth.php';
require_once 'config/database.php';
$error = ''; $ok = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = in_array($_POST['role'] ?? '', ['student', 'faculty'], true) ? $_POST['role'] : 'student'; // admin accounts are not self-registered
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Fill in all fields. Password must be at least 8 characters.';
    } else {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) { $error = 'Email already registered.'; }
        else {
            $pdo->prepare('INSERT INTO users (full_name, email, password, role) VALUES (?,?,?,?)')
                ->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
            $ok = 'Registered! You can now log in.';
        }
    }
}
$pageTitle = 'Register'; require 'includes/header.php';
?>
<div class="card narrow">
  <h2>Register</h2>
  <?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
  <?php if ($ok): ?><p class="success"><?= e($ok) ?></p><?php endif; ?>
  <form method="post">
    <label>Full name <input type="text" name="full_name" required></label>
    <label>Email <input type="email" name="email" required></label>
    <label>Password <input type="password" name="password" minlength="8" required></label>
    <label>Role
      <select name="role"><option value="student">Student</option><option value="faculty">Faculty</option></select>
    </label>
    <button class="btn" type="submit">Create account</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
