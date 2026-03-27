<?php
include(__DIR__ . '/../config/db.php');
session_start();

if (isset($_POST['register'])) {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $pass     = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // Insert into users table
    $query = "INSERT INTO users (name, email, password, role)
              VALUES ('$name', '$email', '$pass', '$role')";

    if (mysqli_query($conn, $query)) {

        $user_id = mysqli_insert_id($conn);
        

        // ROLE SPECIFIC INSERT
        if ($role == 'farmer') {

            $farm_name = $_POST['farm_name'];
            $location  = $_POST['location'];

            mysqli_query($conn,
                "INSERT INTO farmers (user_id, farm_name, location, phone)
                 VALUES ($user_id, '$farm_name', '$location', '$phone')");
        }

        elseif ($role == 'customer') {

            $address = $_POST['address'];

            mysqli_query($conn,
                "INSERT INTO customers (user_id, address, phone)
                 VALUES ($user_id, '$address', '$phone')");
        }

        elseif ($role == 'delivery') {

            $name = $_POST['name'];
            mysqli_query($conn,
                "INSERT INTO delivery_agents (user_id,name, phone)
                 VALUES ($user_id, '$name', '$phone')");
        }

       echo "<script>
            alert('Registration successful! Please login now.');
            window.location.href = 'login.php';
          </script>";
    exit();
        exit;
    }
}
?>


<?php include('../includes/header.php'); ?>

<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-green-50 to-green-100">

    <div class="w-full max-w-md bg-white/80 backdrop-blur-xl p-10 rounded-2xl shadow-2xl border border-green-200">

        <h2 class="text-3xl font-bold text-center text-green-700 mb-6">
            Create an Account
        </h2>

        <form method="POST" class="space-y-4">

            <input type="text" name="name" placeholder="Full Name" required
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none">

            <input type="email" name="email" placeholder="Email Address" required
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none">

            <input type="text" name="phone" placeholder="Phone Number" required
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none">

            <input type="password" name="password" placeholder="Password" required
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none">

            <!-- Role Select -->
            <select name="role" id="roleSelect"
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none">
                <option value="none"> Select Role</option>
                <option value="farmer">Farmer</option>
                <option value="customer">Customer</option>
                <option value="delivery">Delivery Agent</option>
            </select>

            <!-- Farmer Fields -->
            <input type="text" name="farm_name" id="farmName" placeholder="Farm Name"
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none hidden">

            <input type="text" name="location" id="farmerLocation" placeholder="Farm Location"
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none hidden">

            <!-- Customer Field -->
            <input type="text" name="address" id="customerAddress" placeholder="Home Address"
                class="w-full p-3 border rounded-lg bg-gray-50 focus:ring-2 focus:ring-green-500 outline-none hidden">

            <button name="register"
                class="w-full bg-green-600 hover:bg-green-700 transition text-white p-3 rounded-lg font-semibold shadow-md">
                Register
            </button>

            <p class="text-center text-gray-600 text-sm mt-3">
                Already have an account?
                <a href="login.php" class="text-green-700 font-semibold hover:underline">Login</a>
            </p>

        </form>

    </div>
</div>

<script>
document.getElementById('roleSelect').addEventListener('change', function () {

    let role = this.value;
    let farmName = document.getElementById('farmName');
    let farmerLocation = document.getElementById('farmerLocation');
    let customerAddress = document.getElementById('customerAddress');

    farmName.classList.add('hidden');
    farmerLocation.classList.add('hidden');
    customerAddress.classList.add('hidden');

    if (role === 'farmer') {
        farmName.classList.remove('hidden');
        farmerLocation.classList.remove('hidden');
    }

    if (role === 'customer') {
        customerAddress.classList.remove('hidden');
    }
});
</script>

<?php include('../includes/footer.php'); ?>
