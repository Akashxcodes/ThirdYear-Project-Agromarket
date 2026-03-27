<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch Farmer Details */
$result = mysqli_query($conn, "
    SELECT farm_name, location, phone 
    FROM farmers 
    WHERE user_id = $user_id
");

$farmer = mysqli_fetch_assoc($result);

$farm_name = $farmer['farm_name'] ?? "Not Updated";
$location  = $farmer['location'] ?? "Not Provided";
$phone     = $farmer['phone'] ?? "Not Provided";

/* Fetch Farmer Notifications */
$notif_q = mysqli_query($conn, "
    SELECT * FROM farmer_notifications 
    WHERE farmer_id = $user_id
    ORDER BY created_at DESC
");

include('../includes/header.php');
?>

<style>
    .card-hover {
        transition: .3s ease;
    }
    .card-hover:hover {
        transform: translateY(-6px) scale(1.03);
        box-shadow: 0px 15px 30px rgba(0,0,0,0.15);
    }
</style>

<!-- BACKGROUND -->

<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
    <!-- HEADER -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-green-700 mb-3 drop-shadow">
        🌾 Farmer Dashboard
    </h1>
    <p class="text-gray-700 text-lg mb-10">Manage your farm, products & updates.</p>

    <!-- PROFILE CARD -->
    <div class="backdrop-blur-xl bg-white/70 shadow-2xl rounded-2xl p-8 mb-12 border border-gray-200 flex items-center gap-8">

        <div class="w-24 h-24 rounded-full bg-green-600 flex items-center justify-center shadow-lg text-white font-bold text-4xl">
            <?= strtoupper(substr($farm_name, 0, 1)) ?>
        </div>

        <div>
            <h2 class="text-3xl font-semibold text-gray-900">My Farm Profile</h2>

            <p class="text-gray-700 mt-2 text-lg"><strong>Farm Name:</strong> <?= $farm_name ?></p>
            <p class="text-gray-700 text-lg"><strong>Location:</strong> <?= $location ?></p>
            <p class="text-gray-700 text-lg"><strong>Phone:</strong> <?= $phone ?></p>

            <a href="profile.php"
               class="mt-4 inline-block bg-green-600 text-white px-5 py-2.5 rounded-xl 
               hover:bg-green-700 shadow-md transition">
                ✏ Edit Profile
            </a>
        </div>

    </div>

    <!-- MENU CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10 mb-12">

        <!-- ADD PRODUCT -->
        <a href="add-product.php" 
           class="card-hover backdrop-blur-xl bg-white/70 border border-gray-200 text-green-700 p-10 rounded-2xl text-center shadow-xl hover:bg-green-100">
            <div class="text-6xl mb-3">➕</div>
            <h2 class="text-2xl font-bold">Add Product</h2>
        </a>

        <!-- VIEW PRODUCTS -->
        <a href="view-products.php" 
           class="card-hover backdrop-blur-xl bg-white/70 border border-gray-200 text-blue-700 p-10 rounded-2xl text-center shadow-xl hover:bg-blue-100">
            <div class="text-6xl mb-3">📦</div>
            <h2 class="text-2xl font-bold">Manage Products</h2>
        </a>

        <!-- LOGOUT -->
        <a href="../auth/logout.php" 
           class="card-hover backdrop-blur-xl bg-white/70 border border-gray-200 text-red-700 p-10 rounded-2xl text-center shadow-xl hover:bg-red-100">
            <div class="text-6xl mb-3">🚪</div>
            <h2 class="text-2xl font-bold">Logout</h2>
        </a>

    </div>

    <!-- NOTIFICATIONS -->
    <h2 class="text-3xl font-extrabold text-gray-800 mb-6">🔔 Notifications</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        <?php if(mysqli_num_rows($notif_q) == 0): ?>
            <div class="backdrop-blur-xl bg-white/70 border border-gray-200 p-8 rounded-2xl shadow text-gray-500 text-center text-lg">
                No new notifications
            </div>
        <?php else: ?>
            <?php while($n = mysqli_fetch_assoc($notif_q)): ?>
                <div class="backdrop-blur-xl bg-white/70 border border-gray-200 p-6 rounded-2xl shadow-xl hover:shadow-2xl transition">
                    <p class="text-gray-800 text-lg mb-2"><?= $n['message'] ?></p>
                    <p class="text-sm text-gray-500"><?= $n['created_at'] ?></p>

                    <?php if(!$n['is_read']): ?>
                        <a href="mark_read.php?id=<?= $n['id'] ?>" 
                           class="mt-3 inline-block bg-green-600 text-white px-3 py-1.5 rounded-lg shadow hover:bg-green-700">
                            Mark as Read
                        </a>
                    <?php else: ?>
                        <span class="mt-3 inline-block text-green-600 font-semibold">✔ Read</span>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>

</div>

<?php include('../includes/footer.php'); ?>
