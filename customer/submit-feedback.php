<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$order_id = $_POST['order_id'];
$product_ids = $_POST['product_id'];
$ratings = $_POST['rating'];
$reviews = $_POST['review'];

$user_id = $_SESSION['user_id'];

/* Fetch customer ID correctly */
$stmt = $conn->prepare("
    SELECT customer_id 
    FROM customers 
    WHERE user_id = ?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cust = $stmt->get_result()->fetch_assoc();

if (!$cust) {
    die("Customer not found. Check customers table.");
}

$customer_id = $cust['customer_id'];

/* Insert feedback for every product */
for ($i = 0; $i < count($product_ids); $i++) {

    $p = intval($product_ids[$i]);
    $r = intval($ratings[$i]);
    $rev = $reviews[$i];

    $st = $conn->prepare("
        INSERT INTO feedback (customer_id, product_id, order_id, rating, review)
        VALUES (?, ?, ?, ?, ?)
    ");
    $st->bind_param("iiiis", $customer_id, $p, $order_id, $r, $rev);
    $st->execute();
}

header("Location: dashboard.php?feedback_success=1");
exit;
?>
