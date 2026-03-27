<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user details
$query = mysqli_query($conn, "SELECT name, email FROM users WHERE user_id = $user_id");

if ($query && mysqli_num_rows($query) > 0) {
    $user = mysqli_fetch_assoc($query);
    $name = $user['name'];
    $email = $user['email'];
} else {
    $name = "Unknown User";
    $email = "Not Available";
}

include('../includes/header.php');
?>

<!-- Beautiful Background -->
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">

    <!-- Welcome Text -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-green-700 mb-8 drop-shadow">
        👋 Welcome, <?= $name ?>
    </h1>

    <!-- Profile Card -->
    <div class="backdrop-blur-xl bg-white/70 shadow-2xl rounded-2xl p-8 mb-10 border border-gray-200 flex items-center gap-8 transition hover:shadow-3xl">

        <div class="w-24 h-24 rounded-full bg-green-500 flex items-center justify-center 
                    text-4xl font-bold text-white shadow-lg">
            <?= strtoupper(substr($name, 0, 1)) ?>
        </div>

        <div>
            <h2 class="text-3xl font-semibold text-gray-900">My Profile</h2>

            <p class="text-gray-700 mt-2 text-lg"><strong>Name:</strong> <?= $name ?></p>
            <p class="text-gray-700 text-lg"><strong>Email:</strong> <?= $email ?></p>

            <a href="profile.php"
               class="mt-4 inline-block bg-green-600 text-white px-5 py-2.5 rounded-xl 
               hover:bg-green-700 shadow-md transition">
                ✏ Edit Profile
            </a>
        </div>

    </div>

    <!-- Dashboard Menu -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

        <!-- Products -->
        <a href="products.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-green-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">🛍</div>
            <h3 class="text-2xl font-bold text-gray-800">Browse Products</h3>
        </a>

        <!-- Cart -->
        <a href="cart.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-blue-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">🛒</div>
            <h3 class="text-2xl font-bold text-gray-800">View Cart</h3>
        </a>

        <!-- Orders -->
        <a href="orders_list.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-purple-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">📦</div>
            <h3 class="text-2xl font-bold text-gray-800">My Orders</h3>
        </a>

        <!-- Feedback -->
        <a href="view-feedback.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-yellow-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">⭐</div>
            <h3 class="text-2xl font-bold text-gray-800">My Feedback</h3>
        </a>

        <!-- Edit Profile -->
        <a href="profile.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-orange-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">👤</div>
            <h3 class="text-2xl font-bold text-gray-800">Edit Profile</h3>
        </a>

        <!-- Logout -->
        <a href="../auth/logout.php" 
           class="backdrop-blur-xl bg-white/70 rounded-2xl shadow-xl p-10 text-center 
                  hover:bg-red-100 hover:shadow-3xl transition border border-gray-200">
            <div class="text-6xl mb-3">🚪</div>
            <h3 class="text-2xl font-bold text-gray-800">Logout</h3>
        </a>

    </div>

</div>

<?php include('../includes/footer.php'); ?>
