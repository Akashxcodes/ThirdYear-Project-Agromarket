<?php
session_start();
include('../config/db.php');

$farmers = mysqli_query($conn, "SELECT f.farmer_id, u.name, u.email, f.location, f.phone
                                FROM farmers f 
                                JOIN users u ON f.user_id=u.user_id");
?>

<?php include('../includes/header.php'); ?>

<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">

    <h2 class="text-3xl font-bold mb-6 text-gray-800">Manage Farmers</h2>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
        
        <table class="w-full text-center">
            
            <!-- Table Head -->
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="py-3 px-4 text-lg font-semibold">Name</th>
                    <th class="py-3 px-4 text-lg font-semibold">Email</th>
                    <th class="py-3 px-4 text-lg font-semibold">Location</th>
                      <th class="py-3 px-4 text-lg font-semibold">Phone</th>
                    <th class="py-3 px-4 text-lg font-semibold">Actions</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody>
                <?php while($row = mysqli_fetch_assoc($farmers)) { ?>

                <tr class="border-b hover:bg-gray-50 transition">
                    
                    <td class="py-3 px-4"><?php echo $row['name']; ?></td>
                    <td class="py-3 px-4"><?php echo $row['email']; ?></td>
                    <td class="py-3 px-4"><?php echo $row['location']; ?></td>
                    <td class="py-3 px-4"><?php echo $row['phone']; ?></td>


                    <!-- ACTION BUTTONS -->
                    <td class="py-3 px-4">
                        <div class="flex justify-center gap-3">

                            <!-- Edit -->
                            <a href="edit-farmer.php?id=<?= $row['farmer_id']; ?>"
                               class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md shadow transition">
                                Edit
                            </a>

                            <!-- Delete -->
                            <a href="delete-farmer.php?id=<?= $row['farmer_id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this farmer?')"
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
