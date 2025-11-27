<?php
require 'config.php';

// Must be logged in
if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db();

$uid = intval($_SESSION['user_id']);
$cart_id = intval($_GET['id'] ?? 0);

// Validate the cart item belongs to this user only
$check = $conn->query("
    SELECT id 
    FROM cart 
    WHERE id = $cart_id AND user_id = $uid 
    LIMIT 1
");

if (!$check || $check->num_rows == 0) {
    // Invalid or unauthorized removal
    header("Location: cart.php?error=invalid_item");
    exit;
}

// Delete item
$conn->query("DELETE FROM cart WHERE id=$cart_id LIMIT 1");

// Redirect back to cart
header("Location: cart.php?removed=1");
exit;
?>
