<?php
require 'config.php';
$conn = db();

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$uid = $_SESSION['user_id'];
$singleCourseId = intval($_GET['id'] ?? 0);

$checkoutType = "cart"; // default

// BUY NOW (single course)
if ($singleCourseId > 0) {
    $checkoutType = "single";

    $course = $conn->query("SELECT * FROM courses WHERE id=$singleCourseId")->fetch_assoc();
    if (!$course) {
        echo "Course not found";
        exit;
    }

    $total = $course['price'];
}

// CHECKOUT CART
else {
    $items = $conn->query("
        SELECT cart.id AS cart_id, courses.*
        FROM cart
        JOIN courses ON cart.course_id = courses.id
        WHERE cart.user_id = $uid
    ");

    $total = 0;
    $cartItems = [];

    while ($it = $items->fetch_assoc()) {
        $cartItems[] = $it;
        $total += $it['price'];
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Checkout</title>
<link rel="stylesheet" href="css/style.css">

<style>
.checkout-card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 14px rgba(0,0,0,.1);
}
.checkout-item {
    display: flex;
    gap: 12px;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}
.checkout-item img {
    width: 120px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
}
.header {
    padding: 20px;
}
.logo {
    font-size: 24px;
    font-weight: 700;
    color: #6C25FF;
}
.container {
    width: 90%;
    margin: auto;
}
.btn {
    background: #6C25FF;
    color: white;
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">SkillForge</div>
</div>

<div class="container">

    <h2>Checkout</h2>

    <div class="checkout-card">

        <?php if ($checkoutType == "single"): ?>

            <div class="checkout-item">
                <img src="assets/course_images/<?php echo htmlspecialchars($course['thumbnail']); ?>"
                     onerror="this.src='https://via.placeholder.com/200x100?text=No+Image';">
                <div>
                    <b><?php echo htmlspecialchars($course['title']); ?></b><br>
                    GH¢ <?php echo number_format($course['price'], 2); ?>
                </div>
            </div>

        <?php else: ?>

            <?php if (empty($cartItems)): ?>
                <p>Your cart is empty.</p>
                </div></div></body></html>
                <?php exit; ?>
            <?php endif; ?>

            <?php foreach ($cartItems as $c): ?>
                <div class="checkout-item">
                    <img src="assets/course_images/<?php echo htmlspecialchars($c['thumbnail']); ?>"
                         onerror="this.src='https://via.placeholder.com/200x100?text=No+Image';">
                    <div>
                        <b><?php echo htmlspecialchars($c['title']); ?></b><br>
                        GH¢ <?php echo number_format($c['price'], 2); ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>

        <h3>Total: GH¢ <?php echo number_format($total, 2); ?></h3>

        <form method="post" action="paystack_init.php">

            <?php if ($checkoutType == "single"): ?>
                <input type="hidden" name="single_course" value="<?php echo $course['id']; ?>">
            <?php endif; ?>

            <?php if ($checkoutType == "cart"): ?>
                <input type="hidden" name="cart" value="1">
            <?php endif; ?>

            <input type="hidden" name="amount" value="<?php echo $total; ?>">

            <button class="btn" type="submit">Pay with Paystack</button>
        </form>

    </div>

</div>

</body>
</html>
