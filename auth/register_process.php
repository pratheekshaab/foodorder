<?php
session_start();
include '../includes/db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    header("Location: ../register.php?error=Email already exists");
    exit();
}

$query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
mysqli_query($conn, $query);
header("Location: ../login.php?success=Account created! Please login.");
exit();
?>