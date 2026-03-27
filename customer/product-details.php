<?php
session_start();
include('../config/db.php');

$id = $_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE product_id=$id"));
?>

<?php include('../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="max-w-5xl mx-auto p-6 mt-10 bg-white shadow-xl rounded-xl border">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

        <!-- Product Image -->
        <div class="flex justify-center items-center">
            <img src="../uploads/products/<?php echo $product['image']; ?>" 
                 class="h-72 w-full object-cover rounded-lg shadow-md border" 
                 alt="Product Image">
        </div>

        <!-- Product Details -->
        <div>
            <h2 class="text-4xl font-extrabold text-gray-800 mb-3">
                <?php echo $product['product_name']; ?>
            </h2>

            <p class="text-gray-600 text-lg leading-relaxed mb-4">
                <?php echo $product['description']; ?>
            </p>

            <p class="text-3xl font-bold text-green-700 mb-6">
                ₹<?php echo $product['price']; ?>
                <span class="text-lg font-medium text-gray-500">/kg</span>
            </p>

            <hr class="my-4">

            <?php if(isset($_SESSION['user_id'])) { ?>

            <!-- Add to Cart Form -->
            <form method="POST" action="cart.php" class="mt-5">
                
                <input type="hidden" name="product_id" value="<?php echo $id; ?>">

                <label class="block text-gray-700 font-semibold mb-2">Quantity/Kg</label>

            <div class="flex items-center gap-2">
    
    <!-- Minus Button -->
    <button type="button"
        onclick="this.parentNode.querySelector('input[type=number]').stepDown()"
        class="bg-red-500 text-white w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-600 shadow">
        -
    </button>

    <!-- Quantity Input -->
    <input type="number" 
        name="quantity"
        value="1" 
        min="1"
        class="border p-2 rounded-lg w-20 text-center shadow-sm focus:ring-2 focus:ring-green-500" />

    <!-- Plus Button -->
    <button type="button"
        onclick="this.parentNode.querySelector('input[type=number]').stepUp()"
        class="bg-green-500 text-white w-8 h-8 flex items-center justify-center rounded-lg hover:bg-green-600 shadow">
        +
    </button>


                    <button name="add_cart"
                            class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow-md transition">
                        🛒 Add to Cart
                    </button>
                </div>
            </form>

            <?php } else { ?>

            <div class="mt-4">
                <a href="../auth/login.php" 
                   class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg shadow-md inline-block transition">
                    🔐 Login to Add to Cart
                </a>
            </div>

            <?php } ?>

            <!-- Back Button -->
            <a href="../customer/products.php" 
               class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2 rounded-lg shadow-md inline-block mt-4 transition">
                ← Back to Products
            </a>

        </div>

    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>

