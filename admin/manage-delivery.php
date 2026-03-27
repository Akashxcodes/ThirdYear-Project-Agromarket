<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$query = mysqli_query($conn, "
    SELECT d.delivery_id, d.name, d.phone, u.email 
    FROM delivery_agents d
    JOIN users u ON d.user_id = u.user_id
    ORDER BY d.delivery_id DESC
");
include('../includes/header.php');
?>

<div class="p-8 bg-gray-100 min-h-screen">
    <h2 class="text-3xl font-bold mb-6 text-green-700">🚚 Manage Delivery Agents</h2>

    <div class="bg-white shadow-lg rounded-xl p-6">
        <table class="min-w-full border text-left">
            <thead class="bg-green-600 text-white">
                <tr>
                    <th class="py-3 px-4">ID</th>
                    <th class="py-3 px-4">Name</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">Phone</th>
                    <th class="py-3 px-4">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($row = mysqli_fetch_assoc($query)): ?>
                    <tr class="border-b hover:bg-gray-100">
                        <td class="py-2 px-4"><?= $row['delivery_id'] ?></td>
                        <td class="py-2 px-4"><?= $row['name'] ?></td>
                        <td class="py-2 px-4"><?= $row['email'] ?></td>
                        <td class="py-2 px-4"><?= $row['phone'] ?></td>

        

                        <td class="py-2 px-4">
                            <a href="edit-delivery.php?id=<?= $row['delivery_id'] ?>" 
                               class="bg-blue-600 text-white px-3 py-1 rounded mr-2 hover:bg-blue-700">
                                 Edit
                            </a>
                            <a href="delete-delivery.php?id=<?= $row['delivery_id'] ?>"
                               onclick="return confirm('Are you sure you want to delete this delivery agent?');"
                               class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700">
                                 Delete
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include('../includes/footer.php'); ?>