<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Get farmer ID securely
$stmt = $conn->prepare("SELECT farmer_id FROM farmers WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$farmer = $stmt->get_result()->fetch_assoc();
$farmer_id = $farmer['farmer_id'];

// Fetch products
$stmt = $conn->prepare("SELECT * FROM products WHERE farmer_id = ?");
$stmt->bind_param("i", $farmer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php include('../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="p-6">

    <!-- Header + Buttons -->
    <div class="flex justify-between items-center mb-6">

        <h2 class="text-3xl font-bold text-green-700">My Products</h2>

        <div class="flex gap-3">
            <!-- Return to Dashboard Button -->
            <a href="dashboard.php"
               class="bg-gray-600 text-white px-5 py-2 rounded-lg shadow hover:bg-gray-700 transition-all flex items-center gap-2">
                <span class="text-xl">🏠</span> Dashboard
            </a>

            <!-- Add Product Button -->
            <a href="add-product.php"
               class="bg-green-600 text-white px-5 py-2 rounded-lg shadow hover:bg-green-700 transition-all flex items-center gap-2">
                <span class="text-xl">➕</span> Add Product
            </a>
        </div>

    </div>

    <!-- Table Container -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden border border-gray-200">

        <table class="w-full text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="p-3">Image</th>
                    <th class="p-3">Product Name</th>
                    <th class="p-3">Price</th>
                    <th class="p-3">Quantity</th>
                    <th class="p-3">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = $result->fetch_assoc()) { ?>
                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="p-3">
                        <img src="../uploads/products/<?php echo $row['image']; ?>" 
                             class="w-14 h-14 rounded-md object-cover shadow">
                    </td>

                    <td class="p-3 font-semibold text-gray-700">
                        <?php echo $row['product_name']; ?>
                    </td>

                    <td class="p-3 text-green-700 font-bold">
                        ₹<?php echo $row['price']; ?>
                    </td>

                    <td class="p-3">
                        <?php echo $row['quantity']; ?>
                    </td>

                    <td class="p-3">
                        <a href="edit-product.php?id=<?php echo $row['product_id']; ?>" 
                           class="text-blue-600 font-semibold hover:underline mr-2">
                            Edit
                        </a>

                        <a href="delete-product.php?id=<?php echo $row['product_id']; ?>&action=deactivate"
 
                           class="text-red-600 font-semibold hover:underline"
                           onclick="return confirm('Are you sure you want to delete this product?')">
                            Delete
                        </a>
                    </td>

                </tr>
                <?php } ?>
            </tbody>
        </table>

    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
