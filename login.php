<?php
session_start();
require "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        die("Email and password are required.");
    }

    $sql = "SELECT id, username, password FROM users WHERE email = '$email' LIMIT 1";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        $db_hash = $row['password'];

        if (password_verify($password, $db_hash)) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: labsolutions.php");
            exit;
        } else {
            echo "Bad password.";
        }
    } else {
        echo "User not found.";
    }
} else {
    echo "Invalid request.";
}
