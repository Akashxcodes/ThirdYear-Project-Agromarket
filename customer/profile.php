<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* Fetch user info */
$user_q = mysqli_query($conn, "SELECT name, email FROM users WHERE user_id = $user_id");
$user = mysqli_fetch_assoc($user_q);

/* Fetch customer details */
$cus_q = mysqli_query($conn, "SELECT phone, address FROM customers WHERE user_id = $user_id");
$customer = mysqli_fetch_assoc($cus_q);

$phone = $customer['phone'] ?? '';
$address = $customer['address'] ?? '';

include('../includes/header.php');
?>

<div class="p-8 bg-gray-100 min-h-screen">

    <h1 class="text-3xl font-bold text-green-700 mb-6">👤 My Profile</h1>

    <div class="bg-white shadow-lg rounded-xl p-6 max-w-2xl mx-auto">

        <form action="update_profile.php" method="POST">

            <!-- Name -->
            <label class="block text-gray-700 font-semibold mb-1">Full Name</label>
            <input type="text" name="name" value="<?= $user['name'] ?>"
                class="w-full mb-4 p-3 border rounded" required>

            <!-- Email -->
            <label class="block text-gray-700 font-semibold mb-1">Email</label>
            <input type="email" name="email" value="<?= $user['email'] ?>"
                class="w-full mb-4 p-3 border rounded" required>

            <!-- Phone -->
            <label class="block text-gray-700 font-semibold mb-1">Phone Number</label>
            <input type="text" name="phone" value="<?= $phone ?>"
                class="w-full mb-4 p-3 border rounded" placeholder="Enter phone number" required>

            <!-- Address -->
            <label class="block text-gray-700 font-semibold mb-1">Address</label>
            <textarea name="address" class="w-full p-3 border rounded mb-6"
                      placeholder="Enter your address" required><?= $address ?></textarea>

            <button class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                💾 Save Changes
            </button>

        </form>
    </div>

</div>

<!-- Success Popup -->
<?php if(isset($_GET['updated']) && $_GET['updated'] == 1): ?>
<div id="successPopup" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
    <div class="bg-white p-6 rounded-xl shadow-lg text-center max-w-sm animate-fade-in">
        <h2 class="text-2xl font-bold text-green-600 mb-2">✔ Profile Updated!</h2>
        <p class="text-gray-700 mb-4">Your profile has been updated successfully.</p>
        <button onclick="document.getElementById('successPopup').remove()"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Close</button>
    </div>
</div>

<script>
setTimeout(() => {
    const popup = document.getElementById('successPopup');
    if (popup) popup.remove();
}, 3000);
</script>
<?php endif; ?>

<?php include('../includes/footer.php'); ?>
