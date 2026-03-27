<?php
session_start();
include('../config/db.php');

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $pass  = trim($_POST['password']);

    // Prevent SQL Injection
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role']    = $user['role'];

        // Role-based redirect
        switch ($user['role']) {
            case 'admin':
                header("Location: ../admin/dashboard.php");
                break;
            case 'farmer':
                header("Location: ../farmer/dashboard.php");
                break;
            case 'customer':
                header("Location: ../customer/dashboard.php");
                break;
            default:
                header("Location: ../delivery/dashboard.php");
        }

        exit;
    } else {
        $error = "Invalid Email or Password";
    }
}
?>

<?php include('../includes/header.php'); ?>

<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-green-50 to-green-100">

    <div class="w-full max-w-md bg-white/80 backdrop-blur-xl p-10 rounded-2xl shadow-2xl border border-green-200">

        <!-- Logo / Illustration -->
        <div class="flex justify-center mb-6">
            <img src="/agromarket/uploads/products/logo.png" 
                 alt="Login" 
                 class="h-24">
        </div>

        <h2 class="text-4xl font-extrabold text-center text-green-700 mb-2">
            Welcome Back
        </h2>
        <p class="text-center text-gray-600 mb-6">Login to continue your journey</p>

        <?php if (isset($error)): ?>
            <p class="text-red-500 text-center mb-4 font-semibold">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="space-y-5">

            <!-- Email -->
            <div>
                <label class="block font-semibold mb-1 text-gray-700">Email</label>
                <input type="email" 
                       name="email" 
                       required
                       class="w-full p-3 border rounded-lg shadow-sm 
                              focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <!-- Password -->
            <div>
                <label class="block font-semibold mb-1 text-gray-700">Password</label>
                <input type="password" 
                       name="password" 
                       required
                       class="w-full p-3 border rounded-lg shadow-sm 
                              focus:ring-2 focus:ring-green-500 outline-none">
            </div>

            <!-- Forgot Password -->
            <div class="text-right">
                <a href="forgot-password.php"
                   class="text-green-700 font-semibold hover:underline">
                    Forgot Password?
                </a>
            </div>

            <!-- Button -->
            <button name="login"
                    class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg font-semibold text-lg shadow-md transition">
                Login
            </button>
        </form>

        <!-- Register -->
        <p class="text-center mt-6 text-gray-700">
            Don't have an account?  
            <a href="register.php" class="text-green-700 font-semibold hover:underline">
                Register Here
            </a>
        </p>

    </div>
</div>

<?php include('../includes/footer.php'); ?>
