<?php
session_start();
include('../config/db.php');

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id"));

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    mysqli_query($conn, "UPDATE products SET 
    product_name='$name', price='$price', quantity='$qty'
    WHERE product_id=$id");

    header("Location: view-products.php");
}
?>

<?php include('../includes/header.php'); ?>

<div class="max-w-xl mx-auto mt-8 bg-white p-6 shadow">
    <h2 class="text-2xl font-bold mb-4">Edit Product</h2>

    <form method="POST">
        <input type="text" name="name" value="<?php echo $product['product_name']; ?>" class="w-full p-2 border mb-3">
        <input type="number" name="price" value="<?php echo $product['price']; ?>" class="w-full p-2 border mb-3">
        <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" class="w-full p-2 border mb-3">

        <button name="update" class="bg-blue-600 text-white w-full p-2">
            Update Product
        </button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
