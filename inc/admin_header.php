<?php
if (!isset($pageTitle)) $pageTitle = "DYSA Block Booking";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?=htmlspecialchars($pageTitle)?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="/">DYSA Block Booking</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['customer_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="index.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="my_bookings.php">My Bookings</a></li>
          <li class="nav-item"><a class="nav-link" href="book.php">Book Block</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="blocks.php">Manage Blocks</a></li>
          <li class="nav-item"><a class="nav-link" href="manage_bookings.php">Manage Bookings</a></li>
          <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>


        <?php endif; ?>
        <!-- <li class="nav-item"><a class="nav-link" href="/block/admin/login.php">Admin</a></li> -->
      </ul>
    </div>
  </div>
</nav>
<div class="container">
