<?php
session_start();
include('../config/db.php');

$result = mysqli_query($conn, "SELECT * FROM products WHERE status='available'");
?>

<?php include('../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<!-- Page Container -->
<div class="px-10 py-10">

    <!-- Page Header (Centered) -->
    <div class="text-center mb-10">
        <h2 class="text-5xl font-extrabold text-green-700 drop-shadow">
            🌿 Explore Fresh Farm Products
        </h2>
        <p class="text-gray-600 mt-4 text-lg">
            Choose a category or browse all products available from local farmers.
        </p>
    </div>

    <!-- Category Buttons (Centered) -->
    <div class="flex justify-center gap-6 mb-6">

        <a href="categories/vegetables.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition">
           🥦 Vegetables
        </a>

        <a href="categories/fruits.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition">
           🍎 Fruits
        </a>

        <a href="categories/milk.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition">
           🥛 Milk Products
        </a>

        <a href="categories/grains.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition">
           🌾 Grains
        </a>

    </div>

    <!-- Search Bar -->
    <div class="flex justify-center mb-12">
        <input type="text" id="searchInput" placeholder="🔍 Search Products..." 
               class="w-1/2 p-3 border rounded-lg shadow focus:outline-none focus:ring-2 focus:ring-green-500"
               onkeyup="searchProducts()">
    </div>

    <!-- Product Grid -->
    <div id="productGrid" class="grid grid-cols-4 gap-10">

        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="product-card bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition hover:-translate-y-1">

            <img src="../uploads/products/<?php echo $row['image']; ?>" 
                 class="h-44 w-full object-cover">

            <div class="p-5 text-center">
                
                <h3 class="product-name font-semibold text-xl text-gray-800">
                    <?php echo $row['product_name']; ?>
                </h3>

                <p class="text-green-700 text-2xl font-bold mt-2">
                    ₹<?php echo $row['price']; ?> <span class="text-lg font-medium text-gray-600">/kg</span>
                </p>

                <a href="product-details.php?id=<?php echo $row['product_id']; ?>"
                   class="block bg-green-600 hover:bg-green-700 text-white mt-4 py-2.5 rounded-lg font-medium transition">
                   View Details
                </a>

            </div>

        </div>
        <?php } ?>

    </div>

</div>
</div>

<script>
// Live search function
function searchProducts() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const products = document.querySelectorAll('#productGrid .product-card');

    products.forEach(product => {
        const name = product.querySelector('.product-name').textContent.toLowerCase();
        if(name.includes(input)) {
            product.style.display = '';
        } else {
            product.style.display = 'none';
        }
    });
}
</script>

<?php include('../includes/footer.php'); ?>
