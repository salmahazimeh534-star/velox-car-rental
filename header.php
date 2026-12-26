<?php require_once 'init.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VELOX Car Rental</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
  <a class="brand" href="index.php">VELOX</a>
  <a href="index.php">Home</a>
  <a href="cars.php">Cars</a>
  <a href="about.html">About</a>
  <a href="contact.html">Contact</a>
  <?php if (isset($_SESSION["user_id"])): ?><a href="bookings.php">My Bookings</a><?php endif; ?>
  <?php if (($_SESSION["role"] ?? "") === "admin"): ?><a href="admin.php">Admin</a><?php endif; ?>
  <?php if (isset($_SESSION['user_id'])): ?>
    <span>Hi, <?= e($_SESSION['name']) ?></span>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a class="gold" href="register.php">Register</a>
  <?php endif; ?>
</nav>
<main>
