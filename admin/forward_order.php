<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'admin') die("Unauthorized access");

if (!isset($_GET['order_id'])) die("Order ID missing");

$order_id = intval($_GET['order_id']);

// Fetch order items
$order_items = mysqli_query($conn, "
    SELECT oi.product_id, oi.quantity, p.farmer_id, p.product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $order_id
");

while ($item = mysqli_fetch_assoc($order_items)) {
    $farmer_id = $item['farmer_id'];

    // Get farmer phone & name
    $farmer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT farm_name, phone FROM farmers WHERE farmer_id=$farmer_id"));
    $farm_name = $farmer['farm_name'];
    $phone = $farmer['phone'];

    $msg = "Order #$order_id: {$item['quantity']} x {$item['product_name']} from $farm_name. Process immediately!";

    // Insert notification for farmer
    mysqli_query($conn, "INSERT INTO farmer_notifications (farmer_id, order_id, message) VALUES ($farmer_id, $order_id, '$msg')");
}

// Mark admin notification as read
mysqli_query($conn, "UPDATE notifications SET is_read=1 WHERE order_id=$order_id");

header("Location: dashboard.php?success=forwarded");
exit;
?>
