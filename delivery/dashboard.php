<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'delivery') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];


// =========================
// FETCH DELIVERY AGENT DATA
// =========================
$stmt = $conn->prepare("SELECT * FROM delivery_agents WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$agent = $stmt->get_result()->fetch_assoc();
$delivery_id = $agent['delivery_id'];
$delivery_name = $agent['name'];
$delivery_phone = $agent['phone'];


// =========================
// FETCH PENDING ORDERS
// =========================
$query = "
SELECT 
    o.order_id, 
    o.total_amount, 
    o.order_status, 
    u.name AS customer_name,
    c.phone AS customer_phone,
    c.address AS customer_address
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
JOIN users u ON c.user_id = u.user_id
WHERE o.delivery_id = ? 
  AND o.order_status NOT IN ('On the Way', 'Delivered')
ORDER BY o.order_id DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $delivery_id);
$stmt->execute();
$orders = $stmt->get_result();


// =========================
// FETCH RECENT DELIVERIES
// =========================
$recentQuery = "
SELECT 
    o.order_id, 
    o.total_amount, 
    u.name AS customer_name
FROM orders o
JOIN customers c ON o.customer_id = c.customer_id
JOIN users u ON c.user_id = u.user_id
WHERE o.delivery_id = ? 
  AND o.order_status = 'Delivered'
ORDER BY o.order_id DESC 
LIMIT 5
";

$stmt2 = $conn->prepare($recentQuery);
$stmt2->bind_param("i", $delivery_id);
$stmt2->execute();
$recent = $stmt2->get_result();

?>

<?php include('../includes/header.php'); ?>

<div class="p-6 bg-gray-100 min-h-screen">

    <!-- PROFILE CARD -->
    <div class="bg-white p-6 rounded-xl shadow mb-6 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-bold text-green-700">Delivery Dashboard 🚚</h2>
            <p class="text-gray-600 mt-1">Hello, <b><?= $delivery_name ?></b></p>
            <p class="text-gray-600 text-sm">📞 <?= $delivery_phone ?></p>
        </div>

        <div class="text-right">
            <p class="text-lg font-semibold text-gray-700">Agent ID: <?= $delivery_id ?></p>
        </div>
    </div>


    <!-- PENDING ORDERS -->
    <h3 class="text-2xl font-bold mb-3 text-green-600">📦 Pending Deliveries</h3>

    <?php if ($orders->num_rows == 0) { ?>
        <div class="bg-yellow-100 text-yellow-800 p-4 rounded shadow-md mb-6">
            No pending orders to deliver! 🎉
        </div>

    <?php } else { ?>

    <div class="bg-white shadow rounded-xl overflow-hidden mb-8">
        <table class="w-full text-center">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="p-3">Order ID</th>
                    <th class="p-3">Customer</th>
                    <th class="p-3">Phone</th>
                    <th class="p-3">Address</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = $orders->fetch_assoc()) { ?>
                <tr class="border-b hover:bg-gray-50 transition">
                    <td class="p-3"><?= $row['order_id'] ?></td>
                    <td class="p-3 font-semibold"><?= $row['customer_name'] ?></td>
                    <td class="p-3"><?= $row['customer_phone'] ?></td>
                    <td class="p-3"><?= $row['customer_address'] ?></td>
                    <td class="p-3 text-green-700 font-bold">₹<?= $row['total_amount'] ?></td>
                    <td class="p-3 text-blue-600 font-semibold"><?= $row['order_status'] ?></td>

                    <td class="p-3">
                        <a href="update-status.php?id=<?= $row['order_id'] ?>"
                           class="bg-green-600 text-white px-3 py-1 rounded-md hover:bg-green-700 transition">
                            Update Status
                        </a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

    <?php } ?>


    <!-- RECENT DELIVERIES -->
    <h3 class="text-2xl font-bold mb-3 text-green-600">🕒 Recent Deliveries</h3>

    <div class="bg-white p-6 rounded-xl shadow">
        <?php if ($recent->num_rows == 0) { ?>
            <p class="text-gray-500">No deliveries completed yet.</p>

        <?php } else { ?>

        <ul class="space-y-3">
            <?php while ($r = $recent->fetch_assoc()) { ?>
                <li class="bg-gray-50 p-4 rounded shadow flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-800">Order #<?= $r['order_id'] ?></p>
                        <p class="text-gray-500 text-sm">Customer: <?= $r['customer_name'] ?></p>
                    </div>
                    <span class="font-bold text-green-700">₹<?= $r['total_amount'] ?></span>
                </li>
            <?php } ?>
        </ul>

        <?php } ?>
    </div>

</div>

<?php include('../includes/footer.php'); ?>
