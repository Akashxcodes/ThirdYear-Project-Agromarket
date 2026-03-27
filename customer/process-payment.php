<?php
session_start();
include('../config/db.php');

$order_id = $_POST['order_id'];
$payment_method = $_POST['payment_method'];

$stmt = $conn->prepare("INSERT INTO payments (order_id, payment_method, payment_status) VALUES (?, ?, 'Completed')");
$stmt->bind_param("is", $order_id, $payment_method);

if ($stmt->execute()) {
    header("Location: payment-success.php?order_id=" . $order_id);
    exit;
} else {
    echo "Payment failed!";
}
?>
