<?php
session_start();
include('../includes/header.php');
include('../config/db.php');

// -------------------------------
// 1. CHECK DELIVERY ID
// -------------------------------
if (!isset($_GET['id'])) {
    die("<h2 class='text-red-600 text-center mt-10'>Invalid Delivery Agent ID</h2>");
}

$delivery_id = intval($_GET['id']);

// -------------------------------
// 2. FETCH DELIVERY AGENT + USER DATA
// -------------------------------
$query = $conn->prepare("
    SELECT d.delivery_id, d.name, d.phone,
           u.user_id, u.email
    FROM delivery_agents d
    JOIN users u ON d.user_id = u.user_id
    WHERE d.delivery_id = ?
");
$query->bind_param("i", $delivery_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    die("<h2 class='text-red-600 text-center mt-10'>Delivery Agent Not Found!</h2>");
}

$agent = $result->fetch_assoc();


// -------------------------------
// 3. UPDATE DELIVERY AGENT (POST REQUEST)
// -------------------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name    = $_POST['name'];
    $phone   = $_POST['phone'];
    $email   = $_POST['email'];
 

    // Update delivery_agents table
    $updateAgent = $conn->prepare("
        UPDATE delivery_agents 
        SET name=?, phone=?
        WHERE delivery_id=?
    ");
    $updateAgent->bind_param("sss", $name, $phone, $delivery_id);
    $updateAgent->execute();

    // Update email in users table
    $updateUser = $conn->prepare("
        UPDATE users 
        SET email=?
        WHERE user_id=?
    ");
    $updateUser->bind_param("si", $email, $agent['user_id']);
    $updateUser->execute();

    echo "
        <script>
            alert('Delivery Agent Updated Successfully!');
            window.location.href='manage-delivery.php';
        </script>
    ";
}

?>

<!-- -------------------------------
4. DELIVERY AGENT EDIT FORM
-------------------------------- -->
<div class="max-w-lg mx-auto mt-10 bg-white shadow-lg rounded-xl p-8 border">
    <h2 class="text-2xl font-bold text-center text-green-700 mb-6">Edit Delivery Agent</h2>

    <form method="POST" class="space-y-4">

        <!-- Name -->
        <div>
            <label class="font-semibold">Full Name</label>
            <input type="text" name="name" value="<?= $agent['name']; ?>"
                   class="w-full p-2 border rounded-lg" required>
        </div>

        <!-- Email -->
        <div>
            <label class="font-semibold">Email</label>
            <input type="email" name="email" value="<?= $agent['email']; ?>"
                   class="w-full p-2 border rounded-lg" required>
        </div>

        <!-- Phone -->
        <div>
            <label class="font-semibold">Phone</label>
            <input type="text" name="phone" value="<?= $agent['phone']; ?>"
                   class="w-full p-2 border rounded-lg" required>
        </div>

       

        <!-- Submit -->
        <button class="w-full bg-green-600 text-white rounded-lg py-2 hover:bg-green-700">
            Update Delivery Agent
        </button>

    </form>
</div>

<?php include('../includes/footer.php'); ?>