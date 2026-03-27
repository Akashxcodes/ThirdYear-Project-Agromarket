<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

/* Count totals */
$total_farmers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM farmers"))['count'];
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM customers"))['count'];
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$total_delivery = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM delivery_agents"))['count'];

/* Admin notifications */
$notif_q = mysqli_query($conn, "SELECT * FROM notifications WHERE is_read=0 ORDER BY created_at DESC");

include('../includes/header.php');
?>


<div class="min-h-screen p-10" 
     style="background: linear-gradient(135deg, #d6f5e5 0%, #cce6ff 100%);">

    <!-- Heading -->
    <h1 class="text-4xl font-bold mb-8 text-gray-800">Admin Dashboard 🛠️</h1>

    <!-- STAT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- Farmers -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white p-6 rounded-2xl shadow-lg hover:scale-105 transition transform">
            <div class="flex justify-between">
                <h2 class="text-xl font-semibold">Farmers</h2>
                <i class="fa-solid fa-tractor text-3xl opacity-80"></i>
            </div>
            <p class="text-4xl font-bold mt-3"><?= $total_farmers ?></p>
            <a href="manage-farmers.php" class="mt-4 inline-block underline">Manage</a>
        </div>

        <!-- Customers -->
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-2xl shadow-lg hover:scale-105 transition transform">
            <div class="flex justify-between">
                <h2 class="text-xl font-semibold">Customers</h2>
                <i class="fa-solid fa-users text-3xl opacity-80"></i>
            </div>
            <p class="text-4xl font-bold mt-3"><?= $total_customers ?></p>
            <a href="manage-customers.php" class="mt-4 inline-block underline">Manage</a>
        </div>
        <!-- DELIVERY MAN CARD -->
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-6 rounded-2xl shadow-lg hover:scale-105 transition transform">
            <div class="flex justify-between">
                <h2 class="text-xl font-semibold">Delivery Agents</h2>
                <i class="fa-solid fa-truck text-3xl opacity-80"></i>
            </div>
            <p class="text-4xl font-bold mt-3"><?= $total_delivery ?></p>
            <a href="manage-delivery.php" class="mt-4 inline-block underline">Manage</a>
        </div>

        <!-- Products -->
        <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white p-6 rounded-2xl shadow-lg hover:scale-105 transition transform">
            <div class="flex justify-between">
                <h2 class="text-xl font-semibold">Products</h2>
                <i class="fa-solid fa-box text-3xl opacity-80"></i>
            </div>
            <p class="text-4xl font-bold mt-3"><?= $total_products ?></p>
            <a href="manage-products.php" class="mt-4 inline-block underline">Manage</a>
        </div>

        <!-- Orders -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 text-white p-6 rounded-2xl shadow-lg hover:scale-105 transition transform">
            <div class="flex justify-between">
                <h2 class="text-xl font-semibold">Orders</h2>
                <i class="fa-solid fa-cart-shopping text-3xl opacity-80"></i>
            </div>
            <p class="text-4xl font-bold mt-3"><?= $total_orders ?></p>
            <a href="manage-orders.php" class="mt-4 inline-block underline">Manage</a>
        </div>

    </div>


    <!-- NOTIFICATIONS -->
    <h2 class="text-3xl font-bold mt-12 mb-6 text-gray-800 flex items-center gap-2">
        🔔 New Order Notifications
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php if(mysqli_num_rows($notif_q) == 0): ?>
            <div class="bg-white p-6 rounded-2xl shadow text-gray-500 text-center border border-gray-200">
                No new notifications
            </div>
        <?php else: ?>

            <?php while($n = mysqli_fetch_assoc($notif_q)): ?>
                <div class="bg-white p-6 rounded-2xl shadow hover:shadow-xl transition border border-gray-200">

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-bell text-xl text-blue-600"></i>
                        <div>
                            <p class="text-gray-700 font-medium"><?= $n['message'] ?></p>
                            <p class="text-sm text-gray-400 mt-1"><?= $n['created_at'] ?></p>
                        </div>
                    </div>

                    <a href="forward_order.php?order_id=<?= $n['order_id'] ?>"
                        class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium shadow"
                        onclick="return confirm('Forward this order to farmers?')">
                        Forward Order
                    </a>

                </div>
            <?php endwhile; ?>

        <?php endif; ?>

    </div>

</div>


<?php include('../includes/footer.php'); ?>
