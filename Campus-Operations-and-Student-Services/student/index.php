<?php
require_once '../includes/auth.php';
require_role('student', 'admin');
$pageTitle = 'Student'; require '../includes/header.php';
?>
<h2>Student Module</h2>
<p>Add student features here (profile, schedule, announcements, etc.).</p>
<?php require '../includes/footer.php'; ?>
