<?php
require_once 'includes/auth.php';
require_login();
$role = $_SESSION['user']['role'];
$pageTitle = 'Dashboard'; require 'includes/header.php';
?>
<h2>Welcome, <?= e($_SESSION['user']['full_name']) ?> <small>(<?= e($role) ?>)</small></h2>
<div class="grid">
  <?php if ($role === 'admin'): ?>
    <a class="card" href="admin/index.php"><h3>Administrator</h3><p>Manage users and records.</p></a>
    <a class="card" href="operations/index.php"><h3>Campus Operations</h3><p>Maintenance and facilities requests.</p></a>
    <a class="card" href="services/index.php"><h3>Student Services</h3><p>Service requests.</p></a>
  <?php elseif ($role === 'faculty'): ?>
    <a class="card" href="faculty/index.php"><h3>Faculty</h3><p>Faculty module.</p></a>
    <a class="card" href="operations/index.php"><h3>Campus Operations</h3><p>Submit facility requests.</p></a>
  <?php else: ?>
    <a class="card" href="student/index.php"><h3>Student</h3><p>Student module.</p></a>
    <a class="card" href="services/index.php"><h3>Student Services</h3><p>Request a service.</p></a>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
