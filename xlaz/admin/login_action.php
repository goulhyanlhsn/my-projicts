<?php
session_start();
include 'db.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM admins WHERE username='$username'";
$res = mysqli_query($conn, $sql);

if (mysqli_num_rows($res) == 1) {
    $admin = mysqli_fetch_assoc($res);

    if (password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    }
}

header("Location: login.php");
exit;
