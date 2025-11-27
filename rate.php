<?php
require 'config.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db();

$uid = intval($_SESSION['user_id']);
$cid = intval($_POST['course_id']);
$rating = intval($_POST['rating']);
$review = trim($_POST['review'] ?? "");

// use the correct database column name: comment
$stmt = $conn->prepare("INSERT INTO ratings (user_id, course_id, rating, comment) VALUES (?,?,?,?)");
$stmt->bind_param("iiis", $uid, $cid, $rating, $review);
$stmt->execute();

header("Location: course.php?id=" . $cid);
exit;
?>
