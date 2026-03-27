<?php include('../includes/header.php'); ?>

<div class="flex justify-center items-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-200">

        <h2 class="text-3xl font-bold text-center text-green-600 mb-4">Forgot Password?</h2>

        <p class="text-gray-600 text-center mb-6">
            Enter your registered email and we’ll send you instructions to reset your password.
        </p>

        <?php if (isset($error)): ?>
            <p class="text-red-500 text-center mb-4 font-semibold">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <p class="text-green-500 text-center mb-4 font-semibold">
                <?= $success ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">

            <div>
                <label class="block font-semibold mb-1">Email Address</label>
                <input type="email" name="email" required
                       class="w-full p-3 border rounded-md focus:ring-2 focus:ring-green-400 outline-none"
                       placeholder="Enter your email">
            </div>

            <button name="reset"
                    class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-md font-semibold transition">
                Send Reset Link
            </button>
        </form>

        <p class="text-center mt-6 text-gray-600">
            Remember your password?
            <a href="login.php" class="text-green-600 font-semibold hover:underline">Go to Login</a>
        </p>

    </div>
</div>

<?php include('../includes/footer.php'); ?>
