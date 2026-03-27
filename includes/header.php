<?php if (!isset($_SESSION)) session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AgroMarket</title>


     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <link rel="stylesheet" 
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body { font-family: 'Segoe UI', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">


<nav class="bg-green-700 p-4 flex justify-between items-center text-white shadow-lg border-b border-green-600">

    <h1 class="text-2xl font-bold flex items-center gap-2">
       <i class="fas fa-seedling text-yellow-300 animate-pulse"></i>
        AgroMarket
    </h1>

    <div class="space-x-6 text-lg font-medium tracking-wide">

        <a href="/agromarket/index.php" 
           class="hover:text-yellow-300 transition duration-200">
           <i class="fas fa-home"></i> Home
        </a>

        <a href="/agromarket/customer/products.php" 
           class="hover:text-yellow-300 transition duration-200">
           <i class="fas fa-store"></i> Market
        </a>
        <?php if(isset($_SESSION['user_id'])) { ?>

    <?php if($_SESSION['role'] == 'farmer') { ?>
        <a href="/agromarket/farmer/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Dashboard
        </a>
    <?php } ?>

    <?php if($_SESSION['role'] == 'customer') { ?>
        <a href="/agromarket/customer/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Dashboard
        </a>
    <?php } ?>

    <?php if($_SESSION['role'] == 'admin') { ?>
        <a href="/agromarket/admin/dashboard.php" class="hover:text-yellow-300">
            <i class="fas fa-gauge"></i> Admin Panel
        </a>
    <?php } ?>

<?php } ?>


        <?php if(isset($_SESSION['user_id'])) { ?>

            <!-- Logout -->
            <a href="/agromarket/auth/logout.php" 
               class="bg-red-500 hover:bg-red-400 px-4 py-1 rounded-lg shadow transition duration-200">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>

        <?php } else { ?>

            <!-- Login -->
            <a href="/agromarket/auth/login.php" 
               class="bg-white text-green-700 hover:bg-gray-200 px-4 py-1 rounded-lg shadow transition duration-200">
                <i class="fas fa-user"></i> Login
            </a>

        <?php } ?>
    </div>

</nav>
