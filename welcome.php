<?php
$title = "Welcome";
include "includes/header.php";
?>

<div class="container mt-5">
    <h1 class="text-center">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'New Member'); ?>!</h1>
    <p class="text-center">Your account has been created successfully.</p>
    <div class="text-center mt-3">
        <a href="labsolutions.php" class="btn btn-primary">Go to Lab Solutions</a>
    </div>
</div>

<?php include "includes/footer.php"; ?>
