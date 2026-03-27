<?php
session_start();
include('../config/db.php');

$orders = mysqli_query($conn, 
    "SELECT 
        o.order_id,
        o.customer_id,
        o.delivery_id,
        o.total_amount,
        o.order_status,
        d.user_id AS delivery_user
     FROM orders o
     LEFT JOIN delivery_agents d ON o.delivery_id = d.delivery_id
     ORDER BY o.order_id DESC"
);

?>

<?php include('../includes/header.php'); ?>

<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">

    <h2 class="text-3xl font-bold mb-6 text-gray-800">Manage Orders</h2>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
        
        <table class="w-full text-center">

            <!-- Table Head -->
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-lg font-semibold">Order ID</th>
                    <th class="py-3 px-4 text-lg font-semibold">Customer</th>
                    <th class="py-3 px-4 text-lg font-semibold">Delivery</th>
                    <th class="py-3 px-4 text-lg font-semibold">Total Amount</th>
                    <th class="py-3 px-4 text-lg font-semibold">Status</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody>
                <?php while($row = mysqli_fetch_assoc($orders)) { ?>

                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="py-3 px-4 font-semibold text-gray-700">
                        #<?php echo $row['order_id']; ?>
                    </td>

                    <td class="py-3 px-4 text-gray-700">
                        <?php echo $row['customer_id']; ?>
                    </td>

                    <td class="py-3 px-4 text-gray-700">
                        <?php echo $row['delivery_id']; ?>  
                        <br>
                        <span class="text-sm text-gray-500">(User: <?php echo $row['delivery_user']; ?>)</span>
                    </td>

                    <td class="py-3 px-4 font-bold text-green-700">
                        ₹<?php echo number_format($row['total_amount']); ?>
                    </td>

                    <!-- Dynamic Status Color -->
                    <td class="py-3 px-4">
                        <?php 
                            $status = $row['order_status'];
                            $badgeClass = "bg-gray-400";

                            if ($status == "Pending")       $badgeClass = "bg-yellow-500";
                            if ($status == "Completed")     $badgeClass = "bg-green-600";
                            if ($status == "Cancelled")     $badgeClass = "bg-red-600";
                        ?>
                        <span class="px-3 py-1 text-white rounded-full text-sm <?= $badgeClass; ?>">
                            <?= $status; ?>
                        </span>
                    </td>

                </tr>

                <?php } ?>
            </tbody>

        </table>

    </div>

</div>

<?php include('../includes/footer.php'); ?>

