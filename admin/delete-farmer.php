<?php
include('../config/db.php');

$farmer_id = $_GET['id'];

$delete = $conn->prepare("DELETE FROM farmers WHERE farmer_id = ?");
$delete->bind_param("i", $farmer_id);

if ($delete->execute()) {
    echo "<script>alert('Farmer deleted successfully'); window.location='manage-farmers.php';</script>";
} else {
    echo "<script>alert('Deletion failed'); window.location='manage-farmers.php';</script>";
}
?>
