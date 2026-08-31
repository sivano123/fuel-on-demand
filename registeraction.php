<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Phone must be numbers only
    if (!ctype_digit($phone)) {
        echo "<script>alert('Phone number must contain only digits!'); window.location='register.php';</script>";
        exit();
    }

    // Check if email already exists
    $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($checkEmail) > 0) {
        echo "<script>alert('Email already registered! Please use another email.'); window.location='register.php';</script>";
        exit();
    }

    // Hash password normally (no strength rule)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insert new user
    $query = "INSERT INTO users (name, email, phone, password) 
              VALUES ('$name', '$email', '$phone', '$hashedPassword')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration successful! Please login now.'); window.location='login.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
