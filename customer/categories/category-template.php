<?php
session_start();
include('../../config/db.php');

// Detect current file (vegetables.php, fruits.php, grains.php, milk.php)
$currentPage = basename($_SERVER['PHP_SELF'], ".php");

// Convert filename → Category name (Vegetables, Fruits, Grains, Milk)
$categoryName = ucfirst($currentPage);

// Get category_id from categories table
$stmt = $conn->prepare("SELECT category_id FROM categories WHERE category_name = ?");
$stmt->bind_param("s", $categoryName);
$stmt->execute();
$catResult = $stmt->get_result();

if ($catResult->num_rows == 0) {
    die("❌ Category not found in database.");
}

$category_id = $catResult->fetch_assoc()['category_id'];

// Get all products for this category
$stmt = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND status='available'");
$stmt->bind_param("i", $category_id);
$stmt->execute();
$products = $stmt->get_result();
?>

<?php include('../../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<!-- Page Container -->


    <!-- Page Header (Centered) -->
    <div class="text-center mb-12">
        <h2 class="text-5xl font-extrabold text-green-700 drop-shadow">
            🌿 Explore Fresh Farm Products
        </h2>
        <p class="text-gray-600 mt-4 text-lg">
            Choose a category or browse all products available from local farmers.
        </p>
    </div>

    <!-- Category Buttons -->
    <div class="flex justify-center gap-6 mb-10 flex-wrap">
        <a href="vegetables.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition-transform transform hover:scale-105">
           🥦 Vegetables
        </a>

        <a href="fruits.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition-transform transform hover:scale-105">
           🍎 Fruits
        </a>

        <a href="milk.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition-transform transform hover:scale-105">
           🥛 Milk Products
        </a>

        <a href="grains.php" 
           class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-xl shadow-md text-lg transition-transform transform hover:scale-105">
           🌾 Grains
        </a>
    </div>

    <!-- Search Bar -->
    <div class="flex justify-center mb-10">
        <input type="text" id="searchInput" placeholder="🔍 Search Products..." 
            class="w-1/2 p-3 border border-green-300 rounded-xl shadow-md focus:outline-none focus:ring-4 focus:ring-green-400 transition"
            onkeyup="searchProducts()">
    </div>

    <!-- Category Title -->
    <h1 class="text-4xl font-extrabold mb-10 text-green-800 text-center drop-shadow-lg tracking-wide">
        <?php echo $categoryName; ?>
    </h1>

    <!-- Products Grid -->
    <div id="productGrid" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">

        <?php while ($row = $products->fetch_assoc()) { ?>
            <div class="product-card bg-white p-5 shadow-lg rounded-2xl hover:shadow-2xl transition-transform transform hover:-translate-y-2 border border-gray-200">

                <img src="../../uploads/products/<?php echo $row['image']; ?>" 
                     class="h-40 w-full object-cover rounded-xl shadow">

                <h3 class="font-semibold mt-3 text-xl text-gray-800 product-name">
                    <?php echo $row['product_name']; ?>
                </h3>

                <p class="text-green-700 font-bold text-lg mt-1">
                    ₹<?php echo $row['price']; ?> 
                    <span class="text-gray-500 text-sm font-medium">/kg</span>
                </p>

                <a href="../product-details.php?id=<?php echo $row['product_id']; ?>"
                   class="block bg-green-600 hover:bg-green-700 text-white text-center mt-4 py-2 rounded-lg font-medium transition">
                    View Details
                </a>

            </div>
        <?php } ?>

    </div>

</div>


<?php include('../../includes/footer.php'); ?>

<!-- 🔍 Working Search Script -->
<script>
function searchProducts() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let cards = document.querySelectorAll(".product-card");

    cards.forEach(card => {
        let name = card.querySelector(".product-name").innerText.toLowerCase();

        if (name.includes(input)) {
            card.classList.remove("hidden");
        } else {
            card.classList.add("hidden");
        }
    });
}
</script>
