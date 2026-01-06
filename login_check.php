<?php
session_start();
include 'config/database.php';

$user = $_POST['username'];
$pass = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$user'";
$q = mysqli_query($conn,$sql);
$row = mysqli_fetch_assoc($q);

if ($row && password_verify($pass,$row['password'])) {
    $_SESSION['user'] = $row;
    header("Location: dashboard.php");
} else {
    echo "<script>alert('เข้าสู่ระบบล้มเหลว');history.back();</script>";
}
?>
