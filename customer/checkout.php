<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized. Please login.");
}

$user_id = $_SESSION['user_id'];

/* 1. Fetch customer ID */
$stmt = $conn->prepare("SELECT customer_id FROM customers WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$customer_res = $stmt->get_result();

if ($customer_res->num_rows == 0) {
    die("Customer not found.");
}

$customer = $customer_res->fetch_assoc();
$customer_id = $customer['customer_id'];

/* 2. Fetch cart */
$stmt = $conn->prepare("SELECT cart_id FROM carts WHERE customer_id = ?");
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$cart_res = $stmt->get_result();

if ($cart_res->num_rows == 0) {
    die("Your cart is empty.");
}

$cart = $cart_res->fetch_assoc();
$cart_id = $cart['cart_id'];

/* 3. Fetch cart items */
$items_q = mysqli_query($conn, "
    SELECT ci.product_id, ci.quantity, p.price
    FROM cart_items ci 
    JOIN products p ON ci.product_id = p.product_id
    WHERE ci.cart_id = $cart_id
");

if (mysqli_num_rows($items_q) == 0) {
    die("No items found in cart.");
}

/* 4. Calculate total */
$total = 0;
$items = [];
while ($row = mysqli_fetch_assoc($items_q)) {
    $line_total = $row['price'] * $row['quantity'];
    $total += $line_total;

    $items[] = $row; // Store to insert into order_items later
}

/* 5. Assign delivery agent */
$delivery_q = $conn->query("SELECT delivery_id FROM delivery_agents ORDER BY RAND() LIMIT 1");

if ($delivery_q->num_rows == 0) {
    die("⚠ No Delivery Agents Available");
}

$delivery_id = $delivery_q->fetch_assoc()['delivery_id'];

/* 6. Insert into orders */
$stmt = $conn->prepare("INSERT INTO orders (customer_id, delivery_id, total_amount) VALUES (?, ?, ?)");
$stmt->bind_param("iid", $customer_id, $delivery_id, $total);
$stmt->execute();
$order_id = $stmt->insert_id;

/* 7. Insert order items */
foreach ($items as $item) {
    $product_id = $item['product_id'];
    $quantity   = $item['quantity'];
    $price      = $item['price'];

    mysqli_query($conn, "
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES ($order_id, $product_id, $quantity, $price)
    ");
}

/* 8. Clear cart */
$conn->query("DELETE FROM cart_items WHERE cart_id = $cart_id");


// 10. Notify Admin
$notif_message = "New order #$order_id has been placed. Verify and forward to farmers.";
mysqli_query($conn, "INSERT INTO notifications (order_id, message) VALUES ($order_id, '$notif_message')");

/* 9. Redirect */
header("Location: payment.php?order_id=$order_id&amount=$total");
exit();
?>

<?php include('../includes/header.php'); ?>
<div class="text-center mt-10">
    <h2 class="text-3xl font-bold text-green-600">✔ Order Placed Successfully!</h2>
    <p class="mt-2">Delivery Agent Assigned: <strong>#<?= $delivery_id ?></strong></p>
    <p class="text-gray-500">Order ID: <strong>#<?= $order_id ?></strong></p>

    <a href="payment.php?order_id=<?= $order_id ?>&amount=<?= $total ?>"
       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 mt-5 inline-block rounded shadow-md">
       Proceed to Payment
    </a>

    <br><br>

    <a href="products.php"
       class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 mt-3 inline-block rounded shadow-md">
       Continue Shopping
    </a>
</div>
<?php include('../includes/footer.php'); ?>

