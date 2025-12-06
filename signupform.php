<?php 
$title = "Signup"; 
include "includes/header.php"; 
?>

<div class="container mt-5">
    <h2 class="text-center mb-4">Signup</h2>

    <form action="signup.php" method="POST" class="mx-auto" style="max-width:600px;">

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label>User Name</label>
            <input type="text" name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label>Confirm Password</label>
                <input type="password" id="confirm" name="confirm" class="form-control" required>
                <small id="message" class="text-danger"></small>
            </div>
        </div>

        <div class="mb-3">
            <label>Address</label>
            <input type="text" name="address" class="form-control">
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>City</label>
                <input type="text" name="city" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label>Province</label>
                <input type="text" name="province" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label>Postal Code</label>
                <input type="text" name="postalcode" class="form-control">
            </div>
        </div>

        <button class="btn btn-dark w-100">Signup</button>

    </form>
</div>

<script src="assets/js/passwordcheck.js"></script>

<?php include "includes/footer.php"; ?>
