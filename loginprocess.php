<?php
session_start();

if ($_POST) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $conn = mysqli_connect("localhost", "root", "", "web_developement");

    if (!$conn) {
        die("Connection fail: " . mysqli_connect_error());
    }

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $pass);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['login'] = 1;
        header("Location: about.php");
        exit();
    } else {
        header("Location: login.php?error=1");
        exit();
    }
}
?>