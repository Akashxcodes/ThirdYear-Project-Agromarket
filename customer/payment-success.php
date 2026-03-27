<?php 
session_start();
if (isset($_GET['order_id'])) {
    $_SESSION['order_id'] = $_GET['order_id'];
}
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}
include('../includes/header.php');

// Check if order_id exists
$_SESSION['user_id'] = $_SESSION['user_id']; // Should already be set at login
// Add this

$order_id = $_SESSION['order_id'] ?? null;
?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="text-center mt-20">
    <h2 class="text-4xl font-bold text-green-600">🎉 Payment Successful!</h2>
    <p class="mt-2 text-lg text-gray-700">Thank you for your payment.</p>

    <a href="orders_list.php"
       class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 mt-5 inline-block rounded shadow-md">
       View Orders
    </a>
   

    <?php if ($order_id): ?>
        <a href="generate_invoice.php?order_id=<?php echo $order_id; ?>" 
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 mt-4 inline-block rounded shadow-md">
           Download Invoice PDF
        </a>
    <?php else: ?>
        <p class="text-red-600 mt-4 font-semibold">
            ⚠ Invoice cannot be generated — Order ID is missing!
        </p>
    <?php endif; ?>
</div>
</div>
<?php include('../includes/footer.php'); ?>
