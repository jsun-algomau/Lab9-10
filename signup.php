<?php
session_start();
require "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = mysqli_real_escape_string($conn, trim($_POST['first_name'] ?? ''));
    $last_name  = mysqli_real_escape_string($conn, trim($_POST['last_name'] ?? ''));
    $username   = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ''));
    $email      = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $password   = $_POST['password'] ?? '';
    $confirm    = $_POST['confirm'] ?? '';
    $address    = mysqli_real_escape_string($conn, trim($_POST['address'] ?? ''));
    $city       = mysqli_real_escape_string($conn, trim($_POST['city'] ?? ''));
    $province   = mysqli_real_escape_string($conn, trim($_POST['province'] ?? ''));
    $postalcode = mysqli_real_escape_string($conn, trim($_POST['postalcode'] ?? ''));

    if ($password === '' || $password !== $confirm) {
        die("Passwords do not match.");
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (first_name, last_name, username, email, password, address, city, province, postalcode)
            VALUES
            ('$first_name', '$last_name', '$username', '$email', '$hashedPassword',
             '$address', '$city', '$province', '$postalcode')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['user_id'] = $conn->insert_id;
        $_SESSION['username'] = $username;
        header("Location: welcome.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
