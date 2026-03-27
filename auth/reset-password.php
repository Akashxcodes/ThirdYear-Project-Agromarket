<?php
session_start();
include('../../config/db.php');

// Check token availability
if (!isset($_GET['token'])) {
    die("Invalid reset link.");
}

$token = $_GET['token'];

// Check token in database
$stmt = $conn->prepare("SELECT id, reset_expiry FROM users WHERE reset_token=? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($userId, $expiry);
$stmt->fetch();

if ($stmt->num_rows == 0) {
    die("Invalid or expired reset link.");
}

// Check if token expired
if (strtotime($expiry) < time()) {
    die("Reset link expired.");
}

// Handle new password submission
if (isset($_POST['new_password'])) {
    $newPassword = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $update = $conn->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expiry=NULL WHERE id=?");
    $update->bind_param("si", $newPassword, $userId);
    $update->execute();

    $_SESSION['success'] = "Password changed successfully!";
    header("Location: login.php");
    exit();
}
?>

<?php include('../includes/header.php'); ?>

<div class="flex justify-center items-center min-h-screen bg-gray-100">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-200">

        <h2 class="text-3xl font-bold text-center text-green-600 mb-4">Reset Password</h2>

        <form method="POST" class="space-y-4">

            <div>
                <label class="block font-semibold mb-1">New Password</label>
                <input type="password" name="new_password" required
                       class="w-full p-3 border rounded-md focus:ring-2 focus:ring-green-400 outline-none"
                       placeholder="Enter new password">
            </div>

            <button class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-md font-semibold transition">
                Reset Password
            </button>

        </form>
    </div>
</div>

<?php include('../includes/footer.php'); ?>
