<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Unauthorized access.");
}

$delivery_id = $_GET['id'];

// Delete from delivery_agents
$stmt = $conn->prepare("DELETE FROM delivery_agents WHERE delivery_id = ?");
$stmt->bind_param("i", $delivery_id);
if($stmt->execute()) {
      echo "<script>
            alert('Customer deleted successfully');
            window.location='manage-customers.php';
          </script>";
} else {
    echo "<script>
            alert('Failed to delete customer');
            window.location='manage-customers.php';
          </script>";
}


header("Location: manage-delivery.php?deleted=1");
exit;