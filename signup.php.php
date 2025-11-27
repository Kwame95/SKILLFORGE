<?php  
require 'config.php'; 

if($_SERVER['REQUEST_METHOD']=='POST'){
    $conn=db();
    $fn=$_POST['fullname'];
    $email=$_POST['email'];
    $username=$_POST['username'];
    $pw=password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt=$conn->prepare('INSERT INTO users (fullname,email,username,password) VALUES (?,?,?,?)');
    $stmt->bind_param('ssss',$fn,$email,$username,$pw);

    if($stmt->execute()){
        $_SESSION['user_id']=$conn->insert_id;
        $_SESSION['fullname']=$fn;
        $_SESSION['is_admin']=0;
        header('Location: index.php');
        exit;
    } else {
        $error=$stmt->error;
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Sign up - SkillForge</title>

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

.signup-box {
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

    <div class="signup-box">

        <!-- LEFT ILLUSTRATION -->
        <div class="left-art">
            <img src="assets/SKILLFORGE2.png" alt="Signup Illustration">
        </div>

        <!-- RIGHT FORM -->
        <div class="form-box">
            <h1 class="h1">Sign up with email</h1>

            <?php 
            if(isset($error)){
                echo '<div style="background:#ffe5e5;padding:8px;border-radius:6px;color:#b00020;margin-bottom:14px;">'
                .htmlspecialchars($error).'</div>';
            }
            ?>

            <form method="post">
                <input class="input" name="fullname" placeholder="Full name" required>
                <input class="input" name="email" type="email" placeholder="Email" required>
                <input class="input" name="username" placeholder="Username" required>
                <input class="input" name="password" type="password" placeholder="Password" required>

                <button class="btn" type="submit">Continue</button>
            </form>

            <div style="margin-top:15px;font-size:14px;">Other sign up options</div>

            <div class="oauth-row">
                <a class="oauth-btn" href="oauth_google.php">Google</a>
                <a class="oauth-btn" href="oauth_fb.php">Facebook</a>
            </div>

            <p class="center-note">
                Already have an account?  
                <a href="login.php" style="color:#6c25ff;text-decoration:none;">Log in</a>
            </p>
        </div>

    </div>

</div>

</body>
</html>
