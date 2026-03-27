<?php
session_start();
include('../config/db.php');

if (!isset($_GET['id'])) {
    die("Product ID is missing.");
}

$product_id = $_GET['id'];

$delete = "DELETE FROM products WHERE product_id = $product_id";

if (mysqli_query($conn, $delete)) {
    header("Location: manage-products.php?delete_success=1");
    exit();
} else {
    echo "Error deleting product!";
}
?>
