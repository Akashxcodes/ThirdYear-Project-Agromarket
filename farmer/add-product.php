<?php
session_start();
include('../config/db.php');

$user_id = $_SESSION['user_id'];
$farmer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT farmer_id FROM farmers WHERE user_id=$user_id"));
$farmer_id = $farmer['farmer_id'];

/* ✅ Step 1: Fetch all categories */
$category_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");

if (isset($_POST['add'])) {

    $name  = $_POST['name'];
    $desc  = $_POST['description'];
    $price = $_POST['price'];
    $qty   = $_POST['quantity'];
    $cat_id = $_POST['category_id'];   // <-- NEW

    $img = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp, "../uploads/products/$img");

    /* ✅ Step 2: Insert with category_id */
    $query = "INSERT INTO products 
    (farmer_id, category_id, product_name, description, price, quantity, image)
    VALUES ('$farmer_id','$cat_id','$name','$desc','$price','$qty','$img')";

    mysqli_query($conn, $query);
    header("Location: view-products.php");
}
?>

<?php include('../includes/header.php'); ?>

<style>
    .fade-card {
        animation: fadeIn 0.5s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="max-w-xl mx-auto mt-12 bg-white p-8 rounded-xl shadow-xl border fade-card">

    <h2 class="text-3xl font-bold mb-6 text-center text-green-700">➕ Add New Product</h2>

    <form method="POST" enctype="multipart/form-data" class="space-y-4">

        <!-- Product Name -->
        <div>
            <label class="font-semibold text-gray-700">Product Name</label>
            <input type="text" name="name" placeholder="Enter product name"
                   class="w-full p-3 border rounded-md focus:ring-2 focus:ring-green-500 outline-none transition">
        </div>

        <!-- Description -->
        <div>
            <label class="font-semibold text-gray-700">Description</label>
            <textarea name="description" placeholder="Write product details..."
                      class="w-full p-3 border rounded-md h-24 focus:ring-2 focus:ring-green-500 outline-none transition"></textarea>
        </div>

        <!-- Price -->
        <div>
            <label class="font-semibold text-gray-700">Price / kg</label>
            <input type="number" name="price" placeholder="Price per kg"
                   class="w-full p-3 border rounded-md focus:ring-2 focus:ring-green-500 outline-none transition">
        </div>

        <!-- Quantity -->
        <div>
            <label class="font-semibold text-gray-700">Quantity / kg</label>
            <input type="number" name="quantity" placeholder="Available stock (kg)"
                   class="w-full p-3 border rounded-md focus:ring-2 focus:ring-green-500 outline-none transition">
        </div>

        <!-- Category -->
        <div>
            <label class="font-semibold text-gray-700">Select Category</label>
            <select name="category_id"
                    class="w-full p-3 border rounded-md bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none transition">
                <option value="">-- Choose Category --</option>

                <?php while ($row = mysqli_fetch_assoc($category_result)) { ?>
                    <option value="<?= $row['category_id']; ?>">
                        <?= $row['category_name']; ?>
                    </option>
                <?php } ?>

            </select>
        </div>

        <!-- Image Upload -->
        <div>
            <label class="font-semibold text-gray-700">Product Image</label>
            <input type="file" name="image"
                   class="w-full p-2 border rounded-md bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none transition">
        </div>

        <!-- Submit Button -->
        <button name="add"
                class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-md text-lg font-semibold shadow-md transition">
            Add Product
        </button>

    </form>
</div>
</div>

<?php include('../includes/footer.php'); ?>
