<?php 
if (!isset($_SESSION)) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: loginform.php");
    exit;
}
$title = "Lab Solutions"; 
include "includes/header.php"; 
?>

<div class="container mt-5">
    <h1 class="text-center">Lab Solutions</h1>
    <p class="text-center">This is a protected member area.</p>
</div>

<?php include "includes/footer.php"; ?>
