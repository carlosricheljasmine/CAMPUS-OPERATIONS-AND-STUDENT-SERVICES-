<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_login();
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['user']['role'] === 'student') {
    $type = $_POST['service_type'] ?? '';
    $details = trim($_POST['details'] ?? '');
    if ($type !== '' && $details !== '') {
        $pdo->prepare('INSERT INTO service_requests (user_id, service_type, details) VALUES (?,?,?)')->execute([$uid, $type, $details]);
    }
}
$isAdmin = $_SESSION['user']['role'] === 'admin';
$sql = 'SELECT r.*, u.full_name FROM service_requests r JOIN users u ON u.id = r.user_id ' . ($isAdmin ? '' : 'WHERE r.user_id = ? ') . 'ORDER BY r.id DESC';
$st = $pdo->prepare($sql);
$st->execute($isAdmin ? [] : [$uid]);
$rows = $st->fetchAll();
$pageTitle = 'Student Services'; require '../includes/header.php';
?>
<h2>Student Services</h2>
<?php if ($_SESSION['user']['role'] === 'student'): ?>
<form method="post" class="card narrow">
  <label>Service
    <select name="service_type">
      <option>Registrar</option><option>Guidance and Counseling</option><option>Scholarship</option>
      <option>Health Services</option><option>Career and Placement</option><option>Library</option>
    </select>
  </label>
  <label>Details <textarea name="details" required></textarea></label>
  <button class="btn" type="submit">Submit request</button>
</form>
<?php endif; ?>
<table>
  <tr><th>Student</th><th>Service</th><th>Details</th><th>Status</th><th>Date</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['service_type']) ?></td><td><?= e($r['details']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['created_at']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>
