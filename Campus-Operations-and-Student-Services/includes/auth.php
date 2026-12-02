<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function base_url(string $path = ''): string {
    // Adjust if the project is not in the web root's /Campus-Operations-and-Student-Services folder
    return '/Campus-Operations-and-Student-Services/' . ltrim($path, '/');
}
function is_logged_in(): bool { return isset($_SESSION['user']); }
function require_login(): void {
    if (!is_logged_in()) { header('Location: ' . base_url('login.php')); exit; }
}
function require_role(string ...$roles): void {
    require_login();
    if (!in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403); die('Access denied.');
    }
}
function e(?string $s): string { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
