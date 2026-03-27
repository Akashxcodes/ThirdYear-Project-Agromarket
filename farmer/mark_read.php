<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'farmer') die("Unauthorized");

if (!isset($_GET['id'])) die("Notification ID missing");

$id = intval($_GET['id']);
mysqli_query($conn, "UPDATE farmer_notifications SET is_read=1 WHERE id=$id");
header("Location: dashboard.php");
?>
