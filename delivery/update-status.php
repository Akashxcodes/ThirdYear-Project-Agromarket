<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'delivery') {
    header("Location: ../auth/login.php");
    exit;
}

$order_id = $_GET['id'];

// Get current status
$stmt = $conn->prepare("SELECT order_status FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$status = $stmt->get_result()->fetch_assoc()['order_status'];

$new_status = "";

if ($status == "Pending") {
    $new_status = "Out for delivery";
} elseif ($status == "Out for delivery") {
    $new_status = "Delivered";
} else {
    $new_status = "Delivered";
}

$stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE order_id = ?");
$stmt->bind_param("si", $new_status, $order_id);
$stmt->execute();

header("Location: dashboard.php?success=1");
exit;
