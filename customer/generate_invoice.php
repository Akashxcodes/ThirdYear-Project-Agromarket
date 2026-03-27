<?php
session_start();
include('../config/db.php');
require_once("../vendor/autoload.php");

use Dompdf\Dompdf;

/* -----------------------------
   1. CHECK LOGIN + ORDER ID  
------------------------------ */
if (!isset($_SESSION['user_id'])) {
    die("⚠ User not logged in!");
}

if (!isset($_GET['order_id'])) {
    die("⚠ Order ID missing!");
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

/* -----------------------------
   2. FETCH CUSTOMER  
------------------------------ */
$cq = mysqli_query($conn, "
    SELECT c.customer_id, u.name, u.email 
    FROM customers c 
    JOIN users u ON c.user_id = u.user_id
    WHERE c.user_id = $user_id
");

if (!$cq || mysqli_num_rows($cq) == 0) {
    die("⚠ Customer not found!");
}

$customer = mysqli_fetch_assoc($cq);
$customer_id = $customer["customer_id"];

/* -----------------------------
   3. FETCH ORDER  
------------------------------ */
$oq = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE order_id = $order_id AND customer_id = $customer_id
");

if (!$oq || mysqli_num_rows($oq) == 0) {
    die("⚠ Order not found!");
}

$order = mysqli_fetch_assoc($oq);

/* -----------------------------
   4. FETCH ORDER ITEMS  
------------------------------ */
$items_q = mysqli_query($conn, "
    SELECT 
        oi.quantity, 
        oi.price,
        p.product_name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = $order_id
");

if (!$items_q || mysqli_num_rows($items_q) == 0) {
    die("⚠ No products found for this order!");
}

$items_html = "";
$total_price = 0;

while ($item = mysqli_fetch_assoc($items_q)) {

    $line_total = $item['quantity'] * $item['price'];
    $total_price += $line_total;

    $items_html .= "
        <tr>
            <td>{$item['product_name']}</td>
            <td>{$item['quantity']}</td>
            <td>₹ {$item['price']}</td>
            <td>₹ {$line_total}</td>
        </tr>
    ";
}

/* -----------------------------
   5. BUILD PDF HTML  
------------------------------ */

$logo_path = "../uploads/products/logo.png"; // <-- CHANGE TO YOUR LOGO PATH

$html = "
<style>
body { font-family: 'DejaVu Sans', sans-serif; }
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th, td { border: 1px solid #444; padding: 8px; }
h2 { text-align: center; margin-bottom: 5px; }
.header-box {
    text-align: center;
    margin-bottom: 20px;
}
.footer-text {
    text-align: center;
    margin-top: 30px;
    font-size: 16px;
    font-weight: bold;
    color: green;
}
</style>

<div class='header-box'>
    <h1 style='margin:0; color:#0a7b0a;'>AgroMarket</h1>
    <p>Email: support@agromarket.com | Phone: +91 98765 43210</p>
</div>

<h2>Invoice - Order #{$order_id}</h2>

<p><strong>Customer:</strong> {$customer['name']}</p>
<p><strong>Email:</strong> {$customer['email']}</p>
<p><strong>Date:</strong> {$order['created_at']}</p>

<h3>Order Items</h3>

<table>
    <tr style='background:#e6ffe6;'>
        <th>Product</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Total</th>
    </tr>
    {$items_html}
</table>

<h2 style='text-align:right; margin-top:20px;'>Grand Total: ₹ {$total_price}</h2>

<div class='footer-text'>
    Thank You! Visit Again 😊
</div>
";

/* -----------------------------
   6. GENERATE PDF  
------------------------------ */
$dompdf = new Dompdf();
$dompdf->set_option('isHtml5ParserEnabled', true);
$dompdf->set_option('isRemoteEnabled', true);
$dompdf->set_option('defaultFont', 'DejaVu Sans');

$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("Invoice-Order-$order_id.pdf", ["Attachment" => false]);

?>
