<?php
session_start();
include('../config/db.php');

if (!isset($_GET['order_id'])) {
    die("Invalid order!");
}

$order_id = $_GET['order_id'];

// Fetch order total
$stmt = $conn->prepare("SELECT total_amount FROM orders WHERE order_id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
?>

<?php include('../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="max-w-3xl mx-auto bg-white shadow-xl rounded-xl p-8 mt-10">

    <h2 class="text-3xl font-bold text-green-700 text-center mb-8">
        💳 Choose Payment Method
    </h2>

    <!-- Order Summary -->
    <div class="bg-gray-50 p-5 rounded-lg shadow mb-8">
        <h3 class="text-xl font-semibold">Order Summary</h3>
        <p class="text-gray-600 mt-2">Order ID: <strong>#<?php echo $order_id; ?></strong></p>
        <p class="text-green-700 font-bold text-2xl mt-3">
            Total: ₹<?php echo $order['total_amount']; ?>
        </p>
    </div>

    <!-- Payment Methods -->
    <form action="process-payment.php" method="POST" id="paymentForm">

        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">

        <h3 class="text-xl font-semibold mb-3">Select Payment Method</h3>

        <div class="space-y-4">

            <!-- COD -->
            <label class="flex items-center gap-3 p-3 border rounded cursor-pointer hover:bg-gray-100">
                <input type="radio" name="payment_method" value="COD" required>
                <span class="text-lg font-medium">🚚 Cash on Delivery</span>
            </label>

            <!-- UPI -->
            <label class="flex items-center gap-3 p-3 border rounded cursor-pointer hover:bg-gray-100">
                <input type="radio" name="payment_method" value="UPI" required>
                <span class="text-lg font-medium">💰 UPI Payment</span>
            </label>

            <!-- Card -->
            <label class="flex items-center gap-3 p-3 border rounded cursor-pointer hover:bg-gray-100">
                <input type="radio" name="payment_method" value="Card" required>
                <span class="text-lg font-medium">💳 Credit / Debit Card</span>
            </label>

        </div>

        <!-- Dummy UPI UI -->
        <div id="upiBox" class="hidden mt-6 bg-gray-50 p-5 rounded-lg shadow">
            <h4 class="text-lg font-semibold mb-2">Enter UPI ID</h4>
            <input type="text" name="upi_id"
                   placeholder="example@upi"
                   class="w-full p-3 border rounded">
        </div>

        <!-- Dummy Card UI -->
        <div id="cardBox" class="hidden mt-6 bg-gray-50 p-5 rounded-lg shadow">
            <h4 class="text-lg font-semibold mb-2">Enter Card Details</h4>

            <input type="text" name="card_number"
                   placeholder="Card Number"
                   class="w-full p-3 border rounded mb-3">

            <div class="flex gap-3">
                <input type="text" name="expiry"
                       placeholder="MM/YY"
                       class="w-1/2 p-3 border rounded">

                <input type="text" name="cvv"
                       placeholder="CVV"
                       class="w-1/2 p-3 border rounded">
            </div>
        </div>

        <!-- Confirm Payment Button -->
        <button type="submit"
                class="w-full bg-green-600 text-white py-3 rounded-lg mt-8 text-xl font-bold hover:bg-green-700 transition">
            ✔ Confirm Payment
        </button>

    </form>
</div>
</div>

<script>
document.querySelectorAll("input[name='payment_method']").forEach(option => {
    option.addEventListener("change", function() {

        document.getElementById("upiBox").classList.add("hidden");
        document.getElementById("cardBox").classList.add("hidden");

        if (this.value === "UPI") {
            document.getElementById("upiBox").classList.remove("hidden");
        }
        if (this.value === "Card") {
            document.getElementById("cardBox").classList.remove("hidden");
        }
    });
});
</script>

<?php include('../includes/footer.php'); ?>
