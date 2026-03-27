<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized. Please login.");
}

$user_id = $_SESSION['user_id'];

/* Fetch customer ID */
$cust_stmt = $conn->prepare("SELECT customer_id FROM customers WHERE user_id = ?");
$cust_stmt->bind_param("i", $user_id);
$cust_stmt->execute();
$cust_res = $cust_stmt->get_result();

if ($cust_res->num_rows === 0) {
    die("Customer not found.");
}

$customer = $cust_res->fetch_assoc();
$customer_id = $customer['customer_id'];

/* Fetch all orders */
$query = "
    SELECT o.order_id, o.total_amount,
           d.name AS delivery_agent, 
           p.payment_status, p.payment_method
    FROM orders o
    LEFT JOIN delivery_agents d ON o.delivery_id = d.delivery_id
    LEFT JOIN payments p ON o.order_id = p.order_id
    WHERE o.customer_id = ?
    ORDER BY o.order_id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $customer_id);
$stmt->execute();
$orders = $stmt->get_result();

include('../includes/header.php');
?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">

<div class="max-w-4xl mx-auto mt-10">
    <h2 class="text-3xl font-bold text-center text-green-700 mb-6">
        📦 My Orders
    </h2>

    <?php if ($orders->num_rows === 0): ?>
        <div class="text-center p-6 text-gray-500">
            <p>No orders found.</p>
        </div>
    <?php else: ?>

        <div class="overflow-x-auto shadow rounded-lg">
            <table class="min-w-full bg-white border">
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">Order ID</th>
                        <th class="py-3 px-4 text-left">Amount</th>
                        <th class="py-3 px-4 text-left">Payment</th>
                        <th class="py-3 px-4 text-left">Delivery Agent</th>
                        <th class="py-3 px-4 text-left">Action</th>
                        <th class="py-3 px-4 text-left">Feedback</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $orders->fetch_assoc()): ?>
                        <tr class="border-b hover:bg-gray-100">

                            <td class="py-3 px-4 font-semibold">#<?= $row['order_id'] ?></td>

                            <td class="py-3 px-4">₹<?= number_format($row['total_amount'], 2) ?></td>

                            <td class="py-3 px-4">
                                <?php if ($row['payment_status'] == "Completed"): ?>
                                    <span class="text-green-600 font-bold">✔ Paid</span>
                                <?php else: ?>
                                    <span class="text-red-600 font-bold">✖ Pending</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-3 px-4">
                                <?= $row['delivery_agent'] ? $row['delivery_agent'] : "Not Assigned" ?>
                            </td>

                            <td class="py-3 px-4">
                                <?php if ($row['payment_status'] != "Completed"): ?>
                                    <a href="payment.php?order_id=<?= $row['order_id'] ?>&amount=<?= $row['total_amount'] ?>"
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-sm">
                                       Pay Now
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-500">No Action</span>
                                <?php endif; ?>
                            </td>

                            <td class="py-3 px-4">
                                 <?php if ($row['payment_status'] == "Completed"): ?>
                                 <a href="feedback.php?order_id=<?= $row['order_id'] ?>"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded text-sm">
                                    ⭐ Give Feedback
                                    </a>
                                     <?php else: ?>
                                    <span class="text-gray-500">Not Available</span>
                                    <?php endif; ?>
                            </td>


                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>
</div>
<div class="text-center mt-8 mb-10">
    <a href="products.php"
       class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg shadow-md text-lg transition">
        🛒 Shop More
    </a>
</div>
</div>


<?php include('../includes/footer.php'); ?>
