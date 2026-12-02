<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_role('admin');
$users = $pdo->query('SELECT id, full_name, email, role, created_at FROM users ORDER BY id DESC')->fetchAll();
$pageTitle = 'Administrator'; require '../includes/header.php';
?>
<h2>Administrator Module</h2>
<table>
  <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
  <?php foreach ($users as $u): ?>
  <tr><td><?= (int)$u['id'] ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= e($u['created_at']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>
