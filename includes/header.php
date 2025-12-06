<?php
session_start();
if (!isset($title)) {
    $title = "Lab 9 Website";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <title><?php echo $title; ?></title>
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">Algoma University</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="labsolutions.php">Lab Solutions</a></li>
        </ul>

        <div class="d-flex">
        <?php if (isset($_SESSION['user_id'])): ?>
            <span class="navbar-text text-white me-3">
                Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a class="btn btn-warning" href="logout.php">Logout</a>
        <?php else: ?>
            <a class="btn btn-outline-light me-2" href="loginform.php">Login</a>
            <a class="btn btn-warning" href="signupform.php">Signup</a>
        <?php endif; ?>
        </div>
    </div>
  </div>
</nav>

<div style="height:70px;"></div>
