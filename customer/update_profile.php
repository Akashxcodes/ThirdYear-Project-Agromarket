<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$name    = $_POST['name'];
$email   = $_POST['email'];
$phone   = $_POST['phone'];
$address = $_POST['address'];

/* Update users table */
mysqli_query($conn, "
    UPDATE users SET 
    name = '$name',
    email = '$email'
    WHERE user_id = $user_id
");

/* Update customers table */
mysqli_query($conn, "
    UPDATE customers SET 
    phone = '$phone',
    address = '$address'
    WHERE user_id = $user_id
");

header("Location: profile.php?updated=1");
exit;
?>
