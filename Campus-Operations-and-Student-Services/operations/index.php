<?php
require_once '../includes/auth.php';
require_once '../config/database.php';
require_role('admin', 'faculty');
$uid = $_SESSION['user']['id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cat = $_POST['category'] ?? '';
    $loc = trim($_POST['location'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    if ($cat !== '' && $loc !== '' && $desc !== '') {
        $pdo->prepare('INSERT INTO operation_requests (user_id, category, location, description) VALUES (?,?,?,?)')->execute([$uid, $cat, $loc, $desc]);
    }
}
$rows = $pdo->query('SELECT o.*, u.full_name FROM operation_requests o JOIN users u ON u.id = o.user_id ORDER BY o.id DESC')->fetchAll();
$pageTitle = 'Campus Operations'; require '../includes/header.php';
?>
<h2>Campus Operations</h2>
<form method="post" class="card narrow">
  <label>Category
    <select name="category"><option>Facilities and Maintenance</option><option>Security and Safety</option><option>Transportation and Parking</option><option>Procurement</option><option>Health and Sanitation</option></select>
  </label>
  <label>Location <input type="text" name="location" required></label>
  <label>Description <textarea name="description" required></textarea></label>
  <button class="btn" type="submit">Submit request</button>
</form>
<table>
  <tr><th>By</th><th>Category</th><th>Location</th><th>Description</th><th>Status</th><th>Date</th></tr>
  <?php foreach ($rows as $r): ?>
  <tr><td><?= e($r['full_name']) ?></td><td><?= e($r['category']) ?></td><td><?= e($r['location']) ?></td><td><?= e($r['description']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['created_at']) ?></td></tr>
  <?php endforeach; ?>
</table>
<?php require '../includes/footer.php'; ?>
