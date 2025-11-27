<?php 
require 'config.php'; 
$conn = db();

if (session_status() === PHP_SESSION_NONE) session_start();
$user = isset($_SESSION['fullname']) ? $_SESSION['fullname'] : null;

// Fetch courses
$rows = $conn->query("SELECT * FROM courses ORDER BY created_at DESC");

// Fetch latest course for HERO image
$hero = $conn->query("SELECT thumbnail FROM courses ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
$hero_img = $hero ? $hero['thumbnail'] : "default.png";
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>SkillForge - Dashboard</title>
<link rel="stylesheet" href="css/style.css">

<style>

/* GLOBAL ----------------------------------------------------- */
body{
    margin:0;
    font-family:Arial, sans-serif;
    background:#fff;
}

/* TOP NAV ---------------------------------------------------- */
.navbar{
    width:100%;
    display:flex;
    align-items:center;
    padding:15px 30px;
    border-bottom:1px solid #eee;
    position:sticky;
    top:0;
    background:white;
    z-index:50;
}

.nav-logo{
    font-size:26px;
    font-weight:700;
    color:#6C25FF;
    margin-right:30px;
}

.nav-menu{
    display:flex;
    gap:20px;
    font-size:14px;
}

.nav-search{
    flex:1;
    display:flex;
    justify-content:center;
}

.search-box{
    width:60%;
    padding:12px 16px;
    border-radius:40px;
    border:1px solid #ccc;
}

.nav-icons{
    display:flex;
    gap:18px;
    align-items:center;
    font-size:14px;
}

a{
    text-decoration:none;
    color:black;
}

.btn-purple{
    background:#6C25FF;
    color:white !important;
    padding:10px 18px;
    border-radius:6px;
}

/* HERO ------------------------------------------------------- */
.hero{
    width:100%;
    background:linear-gradient(90deg,#FFB021,#F97316);
    color:white;
    padding:40px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-radius:12px;
    margin-top:20px;
}

.hero-text h1{
    font-size:38px;
    font-weight:700;
    margin-bottom:10px;
}

.hero-text p{
    font-size:16px;
}

/* COURSES ---------------------------------------------------- */
.section-title{
    margin-top:35px;
    font-size:24px;
    font-weight:700;
}

.course-grid{
    margin-top:20px;
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(260px,1fr));
    gap:20px;
}

.course-card{
    border:1px solid #eee;
    border-radius:10px;
    overflow:hidden;
    transition:.2s;
    background:white;
}

.course-card:hover{
    box-shadow:0 4px 18px rgba(0,0,0,.08);
}

.course-thumb img{
    width:100%;
    height:150px;
    object-fit:cover;
}

.course-body{
    padding:15px;
}

.course-title{
    font-size:16px;
    font-weight:700;
    margin-bottom:8px;
}

.course-desc{
    font-size:13px;
    color:#555;
    margin-bottom:10px;
}

.star{
    color:#f59e0b;
    margin-right:4px;
}

.course-price{
    font-weight:700;
    margin-top:8px;
}

.course-actions{
    margin-top:15px;
    display:flex;
    gap:8px;
}

.course-actions a{
    flex:1;
    text-align:center;
    padding:10px;
    border-radius:6px;
    font-size:14px;
}

.btn-view{
    background:#6C25FF;
    color:white !important;
}

.btn-cart{
    background:#111;
    color:white !important;
}

/* FOOTER ----------------------------------------------------- */
.footer{
    text-align:center;
    padding:25px;
    font-size:14px;
    color:#777;
    margin-top:40px;
    border-top:1px solid #eee;
}

</style>

</head>

<body>

<!-- TOP NAV -->
<div class="navbar">
    <div class="nav-logo">SkillForge</div>

    <div class="nav-menu">
        <a href="#">Explore</a>
        <a href="#">Plans & Pricing</a>
        <a href="#">Teach on SkillForge</a>
    </div>

    <div class="nav-search">
        <input class="search-box" placeholder="Search for anything">
    </div>

    <div class="nav-icons">
        <?php if($user): ?>
            <span>Welcome, <strong><?php echo htmlspecialchars($user); ?></strong></span>
            <a href="cart.php">🛒</a>
            <a href="#">🔔</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
            <a class="btn-purple" href="signup.php">Sign up</a>
        <?php endif; ?>
    </div>
</div>

<div style="width:90%;margin:auto;">

    <!-- HERO -->
    <div class="hero">
        <div class="hero-text">
            <h1>Build your learning routine</h1>
            <p>Learning 15 minutes a day can pay off in your career.  
            Get started with courses from GH¢9.99.</p>
        </div>

        <!-- DYNAMIC HERO IMAGE -->
        <img 
            src="assets/course_images/<?php echo $hero_img; ?>" 
            alt="Hero Art" 
            style="width:340px;border-radius:12px;"
            onerror="this.src='https://via.placeholder.com/340x200?text=Hero';"
        >
    </div>

    <h2 class="section-title">Available Courses</h2>

    <div class="course-grid">
        <?php while($c = $rows->fetch_assoc()): ?>
        
            <div class="course-card">
            
                <div class="course-thumb">
                    <img 
                        src="assets/course_images/<?php echo htmlspecialchars($c['thumbnail']); ?>" 
                        alt="<?php echo htmlspecialchars($c['title']); ?>"
                        onerror="this.src='https://via.placeholder.com/400x200?text=No+Image';"
                    >
                </div>

                <div class="course-body">

                    <div class="course-title"><?php echo htmlspecialchars($c['title']); ?></div>

                    <div class="course-desc">
                        <?php echo htmlspecialchars(substr($c['description'],0,90)); ?>...
                    </div>

                    <div class="small">
                        <?php
                            $cid = (int)$c['id'];
                            $avg = 0;
                            
                            $rate = @$conn->query("SELECT AVG(rating) AS r FROM ratings WHERE course_id=$cid");
                            if ($rate && $row = $rate->fetch_assoc()) {
                                $avg = round((float)$row['r'],1);
                            }
                            
                            if ($avg > 0) {
                                echo "<span class='star'>★</span> $avg";
                            }
                        ?>
                    </div>

                    <div class="course-price">GH¢ <?php echo htmlspecialchars($c['price']); ?></div>

                    <div class="course-actions">
                        <a class="btn-view" href="course.php?id=<?php echo $cid; ?>">View</a>
                        <a class="btn-cart" href="add_to_cart.php?id=<?php echo $cid; ?>">Add to cart</a>
                    </div>

                </div>

            </div>

        <?php endwhile; ?>
    </div>

</div>

<div class="footer">© 2025 SkillForge clone — Demo</div>

</body>
</html>
