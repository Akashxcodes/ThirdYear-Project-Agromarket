<?php
session_start();
include('../config/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php?error=login_required");
    exit;
}


$user_id = $_SESSION['user_id'];
$customer = mysqli_fetch_assoc(mysqli_query($conn, "SELECT customer_id FROM customers WHERE user_id=$user_id"));
$customer_id = $customer['customer_id'];

/* Create cart if not exists */
$cart = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM carts WHERE customer_id=$customer_id"));
if (!$cart) {
    mysqli_query($conn, "INSERT INTO carts (customer_id) VALUES ($customer_id)");
    $cart_id = mysqli_insert_id($conn);
} else {
    $cart_id = $cart['cart_id'];
}

/* Add to cart */
if (isset($_POST['add_cart'])) {
    $pid = $_POST['product_id'];
    $qty = $_POST['quantity'];

    $item = mysqli_fetch_assoc(mysqli_query($conn, 
        "SELECT * FROM cart_items WHERE cart_id=$cart_id AND product_id=$pid"));

    if ($item) {
        mysqli_query($conn, 
            "UPDATE cart_items SET quantity=quantity+$qty 
             WHERE cart_item_id=".$item['cart_item_id']);
    } else {
        mysqli_query($conn, 
            "INSERT INTO cart_items (cart_id, product_id, quantity)
             VALUES ($cart_id,$pid,$qty)");
    }
}

/* Update quantity */
if (isset($_POST['update_qty'])) {
    mysqli_query($conn, 
        "UPDATE cart_items SET quantity=".$_POST['quantity']."
         WHERE cart_item_id=".$_POST['item_id']);
}

/* Remove item */
if (isset($_GET['remove'])) {
    mysqli_query($conn, 
        "DELETE FROM cart_items WHERE cart_item_id=".$_GET['remove']);
}

$items = mysqli_query($conn, 
    "SELECT c.cart_item_id, p.product_name, p.price, c.quantity 
     FROM cart_items c 
     JOIN products p ON c.product_id=p.product_id
     WHERE c.cart_id=$cart_id");
?>

<?php include('../includes/header.php'); ?>
<div class="min-h-screen bg-gradient-to-br from-green-50 to-green-100 p-10">
<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg mt-6 rounded-lg">

    <h2 class="text-3xl font-bold mb-6 text-green-700">🛒 My Cart</h2>

    <table class="w-full border rounded-lg overflow-hidden">
        <tr class="bg-green-600 text-white text-lg">
            <th class="py-3 px-2">Product</th>
            <th class="py-3 px-2">Price</th>
            <th class="py-3 px-2">Qty</th>
            <th class="py-3 px-2">Total</th>
            <th class="py-3 px-2">Action</th>
        </tr>

        <?php
        $grand = 0;
        while ($row = mysqli_fetch_assoc($items)) {
            $total = $row['price'] * $row['quantity'];
            $grand += $total;
        ?>
        <tr class="border-b hover:bg-gray-100 text-center">
            <td class="py-3 px-2 font-medium"><?php echo $row['product_name']; ?></td>

            <td class="py-3 px-2 text-green-700 font-semibold">
                ₹<?php echo $row['price']; ?> 
                <span class="text-gray-500 text-sm">/kg</span>
            </td>

           <td class="py-3 px-2">
    <form method="POST" class="flex items-center justify-center gap-2">

        <input type="hidden" name="item_id" value="<?php echo $row['cart_item_id']; ?>">

        <div class="flex items-center gap-2">

            <!-- Minus Button -->
            <button type="button"
                onclick="this.parentNode.querySelector('input[type=number]').stepDown()"
                class="bg-red-500 text-white w-8 h-8 flex items-center justify-center rounded-lg hover:bg-red-600 shadow">
                -
            </button>

            <!-- Quantity Input -->
            <input type="number"
                   name="quantity"
                   value="<?php echo $row['quantity']; ?>"
                   min="1"
                   class="border p-2 rounded-lg w-20 text-center shadow-sm focus:ring-2 focus:ring-green-500" />

            <!-- Plus Button -->
            <button type="button"
                onclick="this.parentNode.querySelector('input[type=number]').stepUp()"
                class="bg-green-500 text-white w-8 h-8 flex items-center justify-center rounded-lg hover:bg-green-600 shadow">
                +
            </button>

        </div>

        <!-- Update Button -->
        <button name="update_qty"
                class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded shadow">
            Update
        </button>

    </form>
</td>


            <td class="py-3 px-2 font-bold">₹<?php echo $total; ?></td>

            <td class="py-3 px-2">
                <a href="?remove=<?php echo $row['cart_item_id']; ?>"
                   class="text-red-600 font-medium hover:underline">
                    Remove
                </a>
            </td>
        </tr>
        <?php } ?>

        <tr class="bg-gray-200 font-bold text-lg">
            <td colspan="3" class="py-3 px-2 text-right">Grand Total:</td>
            <td colspan="2" class="py-3 px-2 text-green-700">
                ₹<?php echo $grand; ?>
            </td>
        </tr>
    </table>

    <!-- Buttons -->
    <div class="mt-6 flex justify-between items-center">

        <!-- Add More Products Button -->
        <a href="products.php"
           class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-3 rounded shadow-md text-lg">
            ➕ Add More Products
        </a>

        <!-- Checkout Button -->
        <a href="checkout.php"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded shadow-md text-lg">
           Proceed to Checkout →
        </a>
    </div>

</div>
</div>

<?php include('../includes/footer.php'); ?>
