<?php
include('../includes/header.php');
include('../config/db.php');

// -------------------------------
// 1. CHECK CUSTOMER ID
// -------------------------------
if (!isset($_GET['id'])) {
    die("<h2 class='text-red-600 text-center mt-10'>Invalid Customer ID</h2>");
}

$customer_id = intval($_GET['id']);

// -------------------------------
// 2. FETCH CUSTOMER + USER DATA
// -------------------------------
$query = $conn->prepare("
    SELECT c.customer_id, c.address, c.phone,
           u.user_id, u.name, u.email
    FROM customers c
    JOIN users u ON c.user_id = u.user_id
    WHERE c.customer_id = ?
");
$query->bind_param("i", $customer_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("<h2 class='text-red-600 text-center mt-10'>Customer Not Found!</h2>");
}

$customer = $result->fetch_assoc();


// -------------------------------
// 3. UPDATE CUSTOMER (POST REQUEST)
// -------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $address = $_POST['address'];
    $phone   = $_POST['phone'];

    // Update users table
    $updateUser = $conn->prepare("UPDATE users SET name=?, email=? WHERE user_id=?");
    $updateUser->bind_param("ssi", $name, $email, $customer['user_id']);
    $updateUser->execute();

    // Update customers table
    $updateCustomer = $conn->prepare("UPDATE customers SET address=?, phone=? WHERE customer_id=?");
    $updateCustomer->bind_param("ssi", $address, $phone, $customer_id);
    $updateCustomer->execute();

    echo "
        <script>
            alert('Customer Updated Successfully!');
            window.location.href='manage-customers.php';
        </script>
    ";
}

?>

<!-- -------------------------------
4. CUSTOMER EDIT FORM
-------------------------------- -->
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-xl p-8 border">
    <h2 class="text-2xl font-bold text-center text-green-700 mb-6">Edit Customer</h2>

    <form method="POST" class="space-y-4">

        <div>
            <label class="font-semibold">Name</label>
            <input type="text" name="name" value="<?= $customer['name']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <div>
            <label class="font-semibold">Email</label>
            <input type="email" name="email" value="<?= $customer['email']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <div>
            <label class="font-semibold">Address</label>
            <input type="text" name="address" value="<?= $customer['address']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

         <div>
            <label class="font-semibold">Phone</label>
            <input type="text" name="phone" value="<?= $customer['phone']; ?>"
                   class="w-full p-2 border rounded-lg">
        </div>

        <button name="update"
                class="w-full bg-green-600 text-white rounded-lg py-2 hover:bg-green-700">
            Update Customer
        </button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
