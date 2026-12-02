<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../config/database.php';

function e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect(string $path): never { header('Location: '.$path); exit; }
function is_logged_in(): bool { return isset($_SESSION['user']); }
function require_login(): void { if (!is_logged_in()) redirect('login.php'); }
function current_user(): array { return $_SESSION['user'] ?? []; }
function set_flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf']??'')) {
        http_response_code(400); exit('Invalid request token. Please go back and try again.');
    }
}
function page_header(string $title): void {
    $user=current_user(); $flash=get_flash();
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>'.e($title).' | Campus Operations</title><link rel="stylesheet" href="assets/css/style.css"></head><body>';
    echo '<header class="topbar"><a class="brand" href="dashboard.php"><span class="brand-mark">CO</span><span>Campus Operations<small> & Student Services</small></span></a>';
    if (is_logged_in()) echo '<nav><a href="dashboard.php">Dashboard</a><a href="services.php">Student Services</a><a href="operations.php">Campus Operations</a><a href="users.php">Users</a><a class="logout" href="logout.php">Sign out</a></nav>';
    echo '</header><main class="container">';
    if ($flash) echo '<div class="alert '.e($flash['type']).'">'.e($flash['message']).'</div>';
}
function page_footer(): void { echo '</main><footer>Campus Operations & Student Services · Academic Information Portal</footer><script src="assets/js/app.js"></script></body></html>'; }
