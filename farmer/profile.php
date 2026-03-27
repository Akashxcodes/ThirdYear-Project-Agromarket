<?php
session_start();
include('../config/db.php');

if ($_SESSION['role'] != 'farmer') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$farmer = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM farmers WHERE user_id = $user_id")
);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $farm_name = $_POST['farm_name'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "
        UPDATE farmers 
        SET farm_name='$farm_name', location='$location', phone='$phone'
        WHERE user_id=$user_id
    ");

    echo "<script>
            alert('Profile Updated Successfully!');
            window.location='dashboard.php';
          </script>";
}

include('../includes/header.php');
?>

<div class="max-w-xl mx-auto bg-white p-6 shadow rounded mt-8">
    <h2 class="text-2xl font-bold mb-4 text-green-700">Edit Farmer Profile</h2>

    <form method="POST">
        <label class="block mt-3 font-medium">Farm Name</label>
        <input type="text" name="farm_name" value="<?= $farmer['farm_name'] ?>" 
               class="w-full border p-2 rounded">

        <label class="block mt-3 font-medium">Location</label>
        <input type="text" name="location" value="<?= $farmer['location'] ?>" 
               class="w-full border p-2 rounded">

        <label class="block mt-3 font-medium">Phone Number</label>
        <input type="text" name="phone" value="<?= $farmer['phone'] ?>" 
               class="w-full border p-2 rounded">

        <button class="mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Save Changes
        </button>
    </form>
</div>

<footer class="bg-green-600 text-white text-center p-3 mt-10">
    © 2025 AgroMarket | College Mega Project
</footer>
