<?php
session_start();
include('../config/db.php');

include('../includes/header.php');

/* Fetch all feedback with customer & product details */
$query = "
    SELECT 
        f.feedback_id, 
        f.rating, 
        f.review, 
        f.created_at,
        p.product_name,
        u.name AS customer_name,
        u.email AS customer_email
    FROM feedback f
    JOIN products p ON f.product_id = p.product_id
    JOIN customers c ON f.customer_id = c.customer_id
    JOIN users u ON c.user_id = u.user_id
    ORDER BY f.feedback_id DESC
";

$result = mysqli_query($conn, $query);
?>

<style>
    .star {
        color: #fbbf24;
        font-size: 18px;
    }
    .card-hover { transition: .3s; }
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0px 12px 25px rgba(0,0,0,0.1);
    }
</style>

<div class="p-10 min-h-screen bg-gradient-to-br from-gray-100 to-green-100">

    <h1 class="text-4xl font-bold text-green-700 mb-8 text-center">
        ⭐ Customer Feedback & Reviews
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <?php if (mysqli_num_rows($result) == 0): ?>

            <div class="col-span-3 text-center text-gray-600 bg-white p-6 rounded-xl shadow">
                No feedback available yet.
            </div>

        <?php else: ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>

                <div class="bg-white rounded-xl p-6 shadow card-hover">

                    <!-- Product -->
                    <h2 class="text-xl font-semibold text-green-700">
                        <?= $row['product_name'] ?>
                    </h2>

                    <!-- Stars -->
                    <div class="mt-2">
                        <?php for ($i = 1; $i <= $row['rating']; $i++): ?>
                            <span class="star">★</span>
                        <?php endfor; ?>
                        <?php for ($i = $row['rating'] + 1; $i <= 5; $i++): ?>
                            <span class="star text-gray-300">★</span>
                        <?php endfor; ?>
                    </div>

                    <!-- Review Text -->
                    <p class="mt-3 text-gray-700 italic">
                        “<?= $row['review'] ?>”
                    </p>

                    <hr class="my-4">

                    <!-- Customer -->
                    <p class="text-gray-600 text-sm">
                        <strong>👤 <?= $row['customer_name'] ?></strong><br>
                        <span class="text-gray-500"><?= $row['customer_email'] ?></span>
                    </p>

                    <!-- Date -->
                    <p class="text-gray-400 text-right text-xs mt-3">
                        <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
                    </p>

                </div>

            <?php endwhile; ?>
        <?php endif; ?>

    </div>

</div>

<?php include('../includes/footer.php'); ?>
