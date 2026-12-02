<?php require_once __DIR__ . '/auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Campus Operations and Student Services') ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<nav class="nav">
  <a class="brand" href="<?= base_url('index.php') ?>">Campus Ops &amp; Student Services</a>
  <div>
    <?php if (is_logged_in()): ?>
      <a href="<?= base_url('dashboard.php') ?>">Dashboard</a>
      <a href="<?= base_url('logout.php') ?>">Logout (<?= e($_SESSION['user']['full_name']) ?>)</a>
    <?php else: ?>
      <a href="<?= base_url('login.php') ?>">Login</a>
      <a href="<?= base_url('register.php') ?>">Register</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
