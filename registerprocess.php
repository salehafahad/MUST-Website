<?php
session_start();

if ($_POST) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = $_POST['pass'];
    $confirm = $_POST['confirm_pass'];

    // Empty check
    if (empty($name) || empty($email) || empty($pass)) {
        header("Location: register.php?error=empty");
        exit();
    }

    // Password match check
    if ($pass !== $confirm) {
        header("Location: register.php?error=password");
        exit();
    }

    $conn = mysqli_connect("localhost", "root", "", "web_developement");

    if (!$conn) {
        die("Connection fail: " . mysqli_connect_error());
    }

    // Email already exists check
    $check = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);

    if (mysqli_num_rows($result) > 0) {
        header("Location: register.php?error=exists");
        exit();
    }

    // User insert karo
    $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $pass);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: login.php?success=1");
        exit();
    } else {
        header("Location: register.php?error=empty");
        exit();
    }
}
?>