<?php
require_once 'includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $email=trim($_POST['email']??''); $password=$_POST['password']??'';
    $stmt=db()->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email=? AND status="Active"');
    $stmt->execute([$email]); $user=$stmt->fetch();
    if ($user && password_verify($password,$user['password_hash'])) {
        unset($user['password_hash']); $_SESSION['user']=$user; redirect('dashboard.php');
    }
    $error='Incorrect email or password, or your account is inactive.';
}
page_header('Sign in');
?>
<section class="auth-wrap"><div class="auth-card">
<div class="eyebrow">WELCOME TO YOUR CAMPUS</div><h1>Sign in to your portal</h1><p class="muted">Access campus operations and student services in one place.</p>
<?php if($error): ?><div class="alert error"><?=e($error)?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Email address</label><input type="email" name="email" required placeholder="name@campus.edu">
<label>Password</label><input type="password" name="password" required placeholder="Enter your password">
<button class="btn primary full">Sign in</button></form>
<div class="demo-note"><strong>Demo account</strong><br>admin@campus.edu<br>Password: password</div>
</div></section>
<?php page_footer(); ?>
