<?php
require_once '../includes/auth.php';
require_role('faculty', 'admin');
$pageTitle = 'Faculty'; require '../includes/header.php';
?>
<h2>Faculty Module</h2>
<p>Add faculty features here (profile, schedule, announcements, etc.).</p>
<?php require '../includes/footer.php'; ?>
