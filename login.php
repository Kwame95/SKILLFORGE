<?php require 'config.php'; $error=''; if($_SERVER['REQUEST_METHOD']=='POST'){ $conn=db(); $u=$_POST['username']; $p=$_POST['password']; $stmt=$conn->prepare('SELECT id,fullname,password,is_admin FROM users WHERE username=? OR email=? LIMIT 1'); $stmt->bind_param('ss',$u,$u); $stmt->execute(); $res=$stmt->get_result(); if($res->num_rows){ $row=$res->fetch_assoc(); if(password_verify($p,$row['password'])){ $_SESSION['user_id']=$row['id']; $_SESSION['fullname']=$row['fullname']; $_SESSION['is_admin']=$row['is_admin']; header('Location: index.php'); exit;} else $error='Invalid credentials'; } else $error='User not found'; } ?>
<!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>Log in - SkillForge</title><link rel='stylesheet' href='css/style.css'></head><body>
<div class='header'><div class='logo'>SkillForge</div></div>
<div class='container'>
  <div class='grid card'>
    <div class='left-illustration'><?php if(file_exists('assets/SKILLFORGE.png')) echo '<img src="assets/SKILLFORGE.png">'; ?></div>
    <div class='card'>
      <h1 class='h1'>Log in to continue your learning journey</h1>
      <?php if($error) echo '<div style="color:#b00020;margin-bottom:12px">'.htmlspecialchars($error).'</div>'; ?>
      <form method='post' class='form'>
        <input class='input' name='username' placeholder='Username or email' required>
        <input class='input' name='password' type='password' placeholder='Password' required>
        <button class='btn' type='submit'>Continue</button>
      </form>
      <div class='small'>Other log in options</div>
      <div class='oauth-row'>
        <a class='oauth-btn' href='oauth_google.php'>Login with Google</a>
        <a class='oauth-btn' href='oauth_fb.php'>Login with Facebook</a>
      </div>
      <p class='center-note'>Don't have an account? <a class='link-muted' href='signup.php'>Sign up</a></p>
    </div>
  </div>
</div>
<div class='footer'>Demo - SkillForge clone</div></body></html>