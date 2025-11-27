<?php
require 'config.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db();

$uid = intval($_SESSION['user_id']);
$cid = intval($_GET['id'] ?? 0);

// Validate course ID
$course = $conn->query("SELECT id FROM courses WHERE id=$cid LIMIT 1");
if (!$course || $course->num_rows == 0) {
    header("Location: index.php?error=invalid_course");
    exit;
}

// Check if already purchased
$checkBought = $conn->query("SELECT id FROM purchases WHERE user_id=$uid AND course_id=$cid LIMIT 1");
if ($checkBought && $checkBought->num_rows > 0) {
    header("Location: course.php?id=$cid&msg=already_owned");
    exit;
}

// Check if already in cart
$checkCart = $conn->query("SELECT id FROM cart WHERE user_id=$uid AND course_id=$cid LIMIT 1");
if ($checkCart && $checkCart->num_rows > 0) {
    header("Location: cart.php?msg=already_in_cart");
    exit;
}

// Insert into cart
$stmt = $conn->prepare("INSERT INTO cart (user_id, course_id) VALUES (?, ?)");
$stmt->bind_param("ii", $uid, $cid);
$stmt->execute();

header("Location: cart.php?success=1");
exit;
?>
