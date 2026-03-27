<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user_id'])) {
    die("Please login first.");
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'];

/* Fetch customer ID */
$stmt = $conn->prepare("SELECT customer_id FROM customers WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cust = $stmt->get_result()->fetch_assoc();
$customer_id = $cust['customer_id'];

/* Fetch products in this order using prepared statement */
$pq = $conn->prepare("
    SELECT oi.product_id, p.product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.product_id
    WHERE oi.order_id = ?
");
$pq->bind_param("i", $order_id);
$pq->execute();
$products = $pq->get_result();

include('../includes/header.php');
?>

<style>
.star {
    cursor: pointer;
    font-size: 28px;
    transition: 0.2s;
}
.star:hover {
    transform: scale(1.2);
}
</style>

<div class="max-w-3xl mx-auto bg-white mt-10 p-10 rounded-2xl shadow-2xl border border-gray-200">
    <h2 class="text-4xl font-extrabold text-green-700 mb-8 text-center">
        ⭐ Share Your Feedback
    </h2>

    <form method="POST" action="submit-feedback.php" class="space-y-8">

        <input type="hidden" name="order_id" value="<?= $order_id ?>">

        <?php while ($product = $products->fetch_assoc()): ?>
            <div class="border p-6 rounded-xl bg-gradient-to-r from-green-50 to-gray-50 shadow-md">
                
                <!-- Product Name -->
                <h3 class="font-bold text-2xl text-green-800 mb-4">
                    <?= $product['product_name'] ?>
                </h3>

                <input type="hidden" name="product_id[]" value="<?= $product['product_id'] ?>">

                <!-- Star Rating -->
                <label class="block font-semibold text-lg mb-2">Rating:</label>

                <div class="flex items-center space-x-2 mb-4">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <span class="star text-gray-400"
                              onclick="setRating(this, <?= $i ?>)"
                        >★</span>
                    <?php endfor; ?>
                </div>

                <input type="hidden" name="rating[]" class="rating-value" required>

                <!-- Review Box -->
                <label class="block font-semibold text-lg">Review:</label>
                <textarea name="review[]" rows="3" 
                          class="w-full p-3 border rounded-lg bg-white shadow-inner focus:ring-2 focus:ring-green-400"></textarea>
            </div>
        <?php endwhile; ?>

        <button type="submit" 
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold text-2xl py-4 rounded-xl transition shadow-md">
            Submit Feedback
        </button>

    </form>
</div>

<script>
function setRating(element, rating) {
    const stars = element.parentElement.querySelectorAll(".star");
    const ratingInput = element.parentElement.nextElementSibling;

    stars.forEach((star, index) => {
        star.style.color = (index < rating) ? "gold" : "lightgray";
    });

    ratingInput.value = rating;
}
</script>

<?php include('../includes/footer.php'); ?>
