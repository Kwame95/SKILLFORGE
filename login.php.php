<?php 
require 'config.php'; 
$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $conn=db();
    $u=$_POST['username'];
    $p=$_POST['password'];

    $stmt=$conn->prepare('SELECT id,fullname,password,is_admin FROM users WHERE username=? OR email=? LIMIT 1');
    $stmt->bind_param('ss',$u,$u);
    $stmt->execute();
    $res=$stmt->get_result();

    if($res->num_rows){
        $row=$res->fetch_assoc();
        if(password_verify($p,$row['password'])){
            $_SESSION['user_id']=$row['id'];
            $_SESSION['fullname']=$row['fullname'];
            $_SESSION['is_admin']=$row['is_admin'];
            header('Location: index.php');
            exit;
        } else {
            $error='Invalid credentials';
        }
    } else {
        $error='User not found';
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Log in - SkillForge</title>

<link rel="stylesheet" href="css/style.css">

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #ffffff;
}

.wrapper {
    width: 100%;
    display: flex;
    justify-content: center;
    padding-top: 40px;
}

.login-box {
    width: 90%;
    max-width: 1200px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: #fff;
    padding: 40px;
}

.left-art img {
    width: 100%;
    border-radius: 10px;
}

.form-box {
    padding: 20px;
}

.h1 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 20px;
}

.input {
    width: 100%;
    padding: 14px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
}

.btn {
    width: 100%;
    padding: 14px;
    background: #6c25ff;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 10px;
}

.oauth-row {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.oauth-btn {
    flex: 1;
    background: #eee;
    padding: 12px;
    text-align: center;
    border-radius: 6px;
    color: #000;
    text-decoration: none;
    font-size: 14px;
}

.center-note {
    margin-top: 20px;
    text-align: center;
}
</style>

</head>

<body>

<div class="wrapper">

    <div class="login-box">

        <!-- LEFT ILLUSTRATION -->
        <div class="left-art">
            <?php if(file_exists('assets/SKILLFORGE.png')): ?>
                <img src="assets/SKILLFORGE.png" alt="Login illustration">
            <?php else: ?>
                <img src="https://via.placeholder.com/520x420?text=Login+Illustration">
            <?php endif; ?>
        </div>

        <!-- RIGHT FORM -->
        <div class="form-box">
            <h1 class="h1">Log in to continue your learning journey</h1>

            <?php 
            if($error){
                echo '<div style="background:#ffe5e5;padding:10px;border-radius:6px;color:#b00020;margin-bottom:14px;">'
                .htmlspecialchars($error).'</div>';
            }
            ?>

            <form method="post">
                <input class="input" name="username" placeholder="Username or email" required>
                <input class="input" name="password" type="password" placeholder="Password" required>

                <button class="btn" type="submit">Continue</button>
            </form>

            <div style="margin-top:15px;font-size:14px;">Other login options</div>

            <div class="oauth-row">
                <a class="oauth-btn" href="oauth_google.php">Google</a>
                <a class="oauth-btn" href="oauth_fb.php">Facebook</a>
            </div>

            <p class="center-note">
                Don't have an account?  
                <a href="signup.php" style="color:#6c25ff;text-decoration:none;">Sign up</a>
            </p>
        </div>

    </div>

</div>

</body>
</html>
