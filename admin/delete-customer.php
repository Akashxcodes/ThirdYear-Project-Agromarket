<?php
include('../config/db.php');

$customer_id = $_GET['id'];

$delete = $conn->prepare("DELETE FROM customers WHERE customer_id = ?");
$delete->bind_param("i", $customer_id);

if ($delete->execute()) {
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
?>
