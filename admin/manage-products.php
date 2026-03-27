<?php
session_start();
include('../config/db.php');

$products = mysqli_query($conn, "SELECT p.product_id, p.product_name, p.price, p.quantity, f.farm_name
                                 FROM products p
                                 JOIN farmers f ON p.farmer_id=f.farmer_id");
?>


<?php include('../includes/header.php'); ?>

<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">

    <h2 class="text-3xl font-bold mb-6 text-gray-800">Manage Products</h2>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
        
        <table class="w-full text-center">
            
            <!-- Table Head -->
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-lg font-semibold"> Product Name</th>
                    <th class="py-3 px-4 text-lg font-semibold">Farmer Name</th>
                    <th class="py-3 px-4 text-lg font-semibold">Price</th>
                      <th class="py-3 px-4 text-lg font-semibold">Quantity</th>
                    <th class="py-3 px-4 text-lg font-semibold">Actions</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody>
                <?php while($row = mysqli_fetch_assoc($products)) { ?>

                <tr class="border-b hover:bg-gray-50 transition">
                    
                    <td class="py-3 px-4"><?php echo $row['product_name']; ?></td>
                    <td class="py-3 px-4"><?php echo $row['farm_name']; ?></td>
                    <td class="py-3 px-4">Rs <?php echo $row['price']; ?></td>
                    <td class="py-3 px-4"><?php echo $row['quantity']; ?>Kg</td>


                    <!-- ACTION BUTTONS -->
                    <td class="py-3 px-4">
                        <div class="flex justify-center gap-3">

                            <!-- Edit -->
                            <a href="edit-product.php?id=<?= $row['product_id']; ?>"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md shadow transition">
                                Edit
                            </a>

                            <!-- Delete -->
                            <a href="delete-product.php?id=<?= $row['product_id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this product?')"
                               class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md shadow transition">
                                Delete
                            </a>

                        </div>
                    </td>
                </tr>

                <?php } ?>
            </tbody>

        </table>

    </div>

</div>

<?php include('../includes/footer.php'); ?>

