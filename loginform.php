<?php 
$title = "Login"; 
include "includes/header.php"; 
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Login</h2>

    <form action="login.php" method="POST" class="mx-auto" style="max-width:400px;">
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-dark w-100">Login</button>
    </form>
</div>

<?php include "includes/footer.php"; ?>
