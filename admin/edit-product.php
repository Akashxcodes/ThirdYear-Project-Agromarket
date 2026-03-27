<?php
session_start();
include('../config/db.php');

if (!isset($_GET['id'])) {
    die("Product ID is missing.");
}

$product_id = $_GET['id'];

// Fetch product details
$query = "SELECT * FROM products WHERE product_id = $product_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Product not found.");
}

$product = mysqli_fetch_assoc($result);

// Fetch farmer list
$farmers = mysqli_query($conn, "SELECT farmer_id, farm_name FROM farmers");

// UPDATE PRODUCT
if (isset($_POST['update'])) {

    $name = $_POST['product_name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    $farmer_id = $_POST['farmer_id'];

    $update = "UPDATE products 
               SET product_name='$name', price='$price', quantity='$qty', farmer_id='$farmer_id'
               WHERE product_id=$product_id";

    if (mysqli_query($conn, $update)) {
        header("Location: manage-products.php?success=1");
        exit();
    } else {
        echo "Error updating product!";
    }
}

include('../includes/header.php');
?>

<div class="p-6 bg-gray-100 min-h-screen">

    <h2 class="text-3xl font-bold mb-6 text-gray-800">Edit Product</h2>

    <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-300 max-w-xl mx-auto">

        <form action="" method="POST">

            <!-- Product Name -->
            <label class="block font-semibold mb-1">Product Name</label>
            <input type="text" name="product_name" value="<?= $product['product_name']; ?>"
                   class="w-full p-2 border rounded-lg mb-4" required>

            <!-- Price -->
            <label class="block font-semibold mb-1">Price (Rs)</label>
            <input type="number" name="price" value="<?= $product['price']; ?>"
                   class="w-full p-2 border rounded-lg mb-4" required>

            <!-- Quantity -->
            <label class="block font-semibold mb-1">Quantity (Kg)</label>
            <input type="number" name="quantity" value="<?= $product['quantity']; ?>"
                   class="w-full p-2 border rounded-lg mb-4" required>

            <!-- Farmer -->
            <label class="block font-semibold mb-1">Select Farmer</label>
            <select name="farmer_id" class="w-full p-2 border rounded-lg mb-4" required>
                <?php while ($farmer = mysqli_fetch_assoc($farmers)) { ?>
                    <option value="<?= $farmer['farmer_id']; ?>"
                        <?= $product['farmer_id'] == $farmer['farmer_id'] ? "selected" : ""; ?>>
                        <?= $farmer['farm_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit" name="update"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg font-semibold">
                Update Product
            </button>

        </form>
    </div>

</div>

<?php include('../includes/footer.php'); ?>
