<?php require 'config.php'; if($_SERVER['REQUEST_METHOD']=='POST'){ $conn=db(); $fn=$_POST['fullname']; $email=$_POST['email']; $username=$_POST['username']; $pw=password_hash($_POST['password'],PASSWORD_DEFAULT); $stmt=$conn->prepare('INSERT INTO users (fullname,email,username,password) VALUES (?,?,?,?)'); $stmt->bind_param('ssss',$fn,$email,$username,$pw); if($stmt->execute()){ $_SESSION['user_id']=$conn->insert_id; $_SESSION['fullname']=$fn; $_SESSION['is_admin']=0; header('Location: index.php'); exit; } else $error=$stmt->error; } ?>
<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Sign up - SkillForge</title><link rel='stylesheet' href='css/style.css'></head><body>
<div class='header'><div class='logo'>SkillForge</div></div>
<div class='container'>
  <div class='grid'>
    <div class='left-illustration card'><?php if(file_exists('assets/SKILLFORGE2.png')) echo '<img src="assets/SKILLFORGE2.png">'; ?></div>
    <div class='card'>
      <h1 class='h1'>Sign up with email</h1>
      <?php if(isset($error)) echo '<div style="color:#b00020;margin-bottom:12px">'.htmlspecialchars($error).'</div>'; ?>
      <form method='post' class='form'>
        <input class='input' name='fullname' placeholder='Full name' required>
        <input class='input' name='email' type='email' placeholder='Email' required>
        <input class='input' name='username' placeholder='Username' required>
        <input class='input' name='password' type='password' placeholder='Password' required>
        <button class='btn' type='submit'>Continue</button>
      </form>
      <div class='small'>Other sign up options</div>
      <div class='oauth-row'>
        <a class='oauth-btn' href='oauth_google.php'>Sign up with Google</a>
        <a class='oauth-btn' href='oauth_fb.php'>Sign up with Facebook</a>
      </div>
      <p class='center-note'>Already have an account? <a class='link-muted' href='login.php'>Log in</a></p>
    </div>
  </div>
</div>
<div class='footer'>Demo - SkillForge clone</div></body></html>