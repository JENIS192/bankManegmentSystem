<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?php echo APP_NAME; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/style.css">
</head>
<body>
<nav class="topbar">
  <!-- <div class="brand"><?php echo APP_NAME; ?></div> -->
  <div class="spacer"></div>
  <?php if(isset($_SESSION['user'])): ?>
  <!-- <a href="<?php echo BASE_URL; ?>/dashboard.php">Dashboard</a>
  <a href="<?php echo BASE_URL; ?>/customers/list.php">Customers</a>
  <a href="<?php echo BASE_URL; ?>/accounts/list.php">Accounts</a>
  <a href="<?php echo BASE_URL; ?>/transactions/list.php">Transactions</a>
  <a href="<?php echo BASE_URL; ?>/loans/list.php">Loans</a>
  <a href="<?php echo BASE_URL; ?>/admin/reports.php">Reports</a>
  <a href="<?php echo BASE_URL; ?>/logout.php" class="btn">Logout</a>
  <?php endif; ?> -->
</nav>
<main class="container">
