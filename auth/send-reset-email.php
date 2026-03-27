<?php
session_start();
include('../../config/db.php'); // database connection

if (isset($_POST['email'])) {

    $email = $_POST['email'];

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 0) {
        $_SESSION['error'] = "Email not found!";
        header("Location: forgot-password.php");
        exit();
    }

    // Create Reset Token
    $token = bin2hex(random_bytes(32));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // Save token in DB
    $stmt = $conn->prepare("UPDATE users SET reset_token=?, reset_expiry=? WHERE email=?");
    $stmt->bind_param("sss", $token, $expiry, $email);
    $stmt->execute();

    // Reset link
    $resetLink = "http://localhost/agromarket/customer/auth/reset-password.php?token=" . $token;

    // Send email (simple mail function)
    $subject = "AgroMarket - Reset Your Password";
    $message = "Click the link to reset your password:\n\n" . $resetLink;
    $headers = "From: no-reply@agromarket.com";

    mail($email, $subject, $message, $headers);

    $_SESSION['success'] = "Reset link sent to your email!";
    header("Location: forgot-password.php");
    exit();
}
?>
