<?php
require 'config.php';

if (!is_logged_in()) {
    header("Location: login.php");
    exit;
}

$conn = db();
$uid = $_SESSION['user_id'];

$items = $conn->query("
    SELECT cart.id AS cart_id, courses.*
    FROM cart
    JOIN courses ON cart.course_id = courses.id
    WHERE cart.user_id = $uid
");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Your Cart</title>
<link rel="stylesheet" href="css/style.css">

<style>
.cart-card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 4px 14px rgba(0,0,0,.1);
}
.cart-item{
    display:flex;
    align-items:center;
    gap:15px;
    padding:12px 0;
    border-bottom:1px solid #eee;
}
.cart-item img{
    width:120px;
    height:70px;
    object-fit:cover;
    border-radius:6px;
}
.cart-info{
    flex:1;
}
.cart-remove{
    color:red;
    font-size:14px;
    text-decoration:none;
    margin-left:10px;
}
.header{
    padding:20px;
}
.logo{
    font-size:24px;
    font-weight:700;
    color:#6C25FF;
}
.container{
    width:90%;
    margin:auto;
}
.btn{
    background:#6C25FF;
    color:white;
    padding:12px 20px;
    border-radius:8px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="header">
    <div class="logo">SkillForge</div>
</div>

<div class="container">

    <h2>Your Cart</h2>

    <div class="cart-card">

        <?php
        $total = 0;
        if ($items->num_rows == 0):
        ?>

            <p>Your cart is empty.</p>

        <?php else: ?>

            <?php while ($it = $items->fetch_assoc()): 
                $total += $it['price'];
            ?>
                <div class="cart-item">

                    <img 
                        src="assets/course_images/<?php echo htmlspecialchars($it['thumbnail']); ?>"
                        onerror="this.src='https://via.placeholder.com/200x100?text=No+Image';"
                    >

                    <div class="cart-info">
                        <b><?php echo htmlspecialchars($it['title']); ?></b><br>
                        GH¢ <?php echo number_format($it['price'], 2); ?>
                    </div>

                    <a class="cart-remove" 
                       href="remove_cart.php?id=<?php echo $it['cart_id']; ?>">
                        Remove
                    </a>

                </div>
            <?php endwhile; ?>

            <h3 style="text-align:right;margin-top:15px;">
                Total: GH¢ <?php echo number_format($total, 2); ?>
            </h3>

            <div style="text-align:right;margin-top:10px;">
                <a class="btn" href="checkout.php">Checkout</a>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
