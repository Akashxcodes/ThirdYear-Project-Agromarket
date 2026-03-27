<?php
include('../includes/header.php');
include('../config/db.php');

// Get farmer ID
$farmer_id = $_GET['id'];

// Fetch existing farmer data
$query = $conn->prepare("SELECT * FROM farmers WHERE farmer_id = ?");
$query->bind_param("i", $farmer_id);
$query->execute();
$result = $query->get_result();
$farmer = $result->fetch_assoc();

// Update farmer data
if (isset($_POST['update'])) {
    $farm_name = $_POST['farm_name'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];

    $update = $conn->prepare("UPDATE farmers SET farm_name=?, location=?, phone=? WHERE farmer_id=?");
    $update->bind_param("sssi", $farm_name, $location, $phone, $farmer_id);

    if ($update->execute()) {
        echo "<script>alert('Farmer updated successfully'); window.location='manage-farmers.php';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-xl p-8 border">
    <h2 class="text-2xl font-bold text-center text-green-700 mb-6">Edit Farmer</h2>

    <form method="POST" class="space-y-4">

        <div>
            <label class="font-semibold">Farm Name</label>
            <input type="text" name="farm_name" value="<?= $farmer['farm_name']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <div>
            <label class="font-semibold">Location</label>
            <input type="text" name="location" value="<?= $farmer['location']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <div>
            <label class="font-semibold">Phone</label>
            <input type="text" name="phone" value="<?= $farmer['phone']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <button name="update"
                class="w-full bg-green-600 text-white rounded-lg py-2 hover:bg-green-700">
            Update Farmer
        </button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
