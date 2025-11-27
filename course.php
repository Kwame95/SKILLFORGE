<?php
require 'config.php';
$conn = db();

if (session_status() === PHP_SESSION_NONE) session_start();

$id = intval($_GET['id'] ?? 0);

// Fetch course
$course = $conn->query("SELECT * FROM courses WHERE id=$id")->fetch_assoc();
if (!$course) {
    echo "Course not found";
    exit;
}

$uid = $_SESSION['user_id'] ?? 0;

// Check if purchased
$bought = false;
if ($uid) {
    $chk = @$conn->query("SELECT id FROM purchases WHERE user_id=$uid AND course_id=$id LIMIT 1");
    $bought = $chk && $chk->num_rows > 0;
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo htmlspecialchars($course['title']); ?></title>
<link rel="stylesheet" href="css/style.css">

<style>
.course-wrapper{
    width:90%;
    margin:30px auto;
}
.course-card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 4px 14px rgba(0,0,0,.08);
}
.course-thumb img{
    width:100%;
    height:300px;
    border-radius:10px;
    margin-bottom:20px;
    object-fit:cover;
}
.course-title{
    font-size:28px;
    font-weight:700;
    margin-bottom:10px;
}
.course-price{
    margin-top:10px;
    font-size:18px;
    font-weight:700;
}
.btn-buy{
    background:#6C25FF;
    color:white;
    padding:12px 20px;
    border-radius:6px;
    display:inline-block;
    margin-right:10px;
}
.btn-cart{
    background:#111;
    color:white;
    padding:12px 20px;
    border-radius:6px;
    display:inline-block;
}
.input{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:6px;
}
.header{
    padding:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    font-size:24px;
    font-weight:700;
    color:#6C25FF;
}
</style>

</head>
<body>

<div class="header">
    <div class="logo">SkillForge</div>
    <a href="index.php" style="margin-right:20px">← Back</a>
</div>

<div class="course-wrapper">
    <div class="course-card">

        <!-- COURSE IMAGE -->
        <div class="course-thumb">
            <img 
                src="assets/course_images/<?php echo htmlspecialchars($course['thumbnail']); ?>"
                alt="<?php echo htmlspecialchars($course['title']); ?>"
                onerror="this.src='https://via.placeholder.com/600x300?text=No+Image';"
            >
        </div>

        <div class="course-title"><?php echo htmlspecialchars($course['title']); ?></div>

        <p><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>

        <div class="course-price">Price: GH¢ <?php echo number_format($course['price'], 2); ?></div>

        <!-- PURCHASE LOGIC -->
        <?php if ($bought): ?>

            <h2 style="margin-top:20px;">Course Video</h2>
            <div style="margin-top:10px;">
                <?php echo $course['video_url']; ?>
            </div>

        <?php else: ?>

            <a class="btn-buy" href="checkout.php?id=<?php echo $id; ?>">Buy now</a>
            <a class="btn-cart" href="add_to_cart.php?id=<?php echo $id; ?>">Add to cart</a>

        <?php endif; ?>

        <!-- RATING SECTION -->
        <h3 style="margin-top:30px;">Rate this course</h3>

        <?php if ($uid): ?>
            <form method="post" action="rate.php">
                <input type="hidden" name="course_id" value="<?php echo $id; ?>">

                <select name="rating" class="input">
                    <option>5</option>
                    <option>4</option>
                    <option>3</option>
                    <option>2</option>
                    <option>1</option>
                </select>

                <textarea class="input" name="review" placeholder="Write a review..."></textarea>

                <button class="btn-buy" style="margin-top:10px;">Submit Rating</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Log in</a> to rate this course.</p>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
