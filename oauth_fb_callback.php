<?php
require 'config.php'; $conn = db();
$code = $_GET['code'] ?? '';
if(!$code){ echo 'No code'; exit; }
$redirect = 'http://' . $_SERVER['HTTP_HOST'] . '/oauth_fb_callback.php';
// exchange
$token_url = 'https://graph.facebook.com/v16.0/oauth/access_token?' . http_build_query([
  'client_id'=>FB_APP_ID,
  'redirect_uri'=>$redirect,
  'client_secret'=>FB_APP_SECRET,
  'code'=>$code
]);
$resp = file_get_contents($token_url);
$json = json_decode($resp, true);
$access = $json['access_token'] ?? '';
if(!$access){ echo 'Token error'; exit; }
// get user
$user = json_decode(file_get_contents('https://graph.facebook.com/me?fields=id,name,email&access_token='.$access), true);
$email = $user['email'] ?? null;
$oauth_id = $user['id'] ?? null;
$fullname = $user['name'] ?? 'FB User';
if(!$oauth_id){ echo 'No user id'; exit; }
// upsert
$stmt=$conn->prepare("SELECT id FROM users WHERE oauth_provider='facebook' AND oauth_id=? LIMIT 1");
$stmt->bind_param('s',$oauth_id); $stmt->execute(); $r=$stmt->get_result();
if($r->num_rows){ $u=$r->fetch_assoc(); $uid=$u['id']; }
else {
    $username = preg_replace('/\W+/', '_', strtolower($fullname));
    $stmt=$conn->prepare("INSERT INTO users (fullname,email,username,oauth_provider,oauth_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param('sssss',$fullname,$email,$username,$provider,$oauth_id); $provider='facebook'; $stmt->execute(); $uid=$conn->insert_id;
}
session_start(); $_SESSION['user_id']=$uid; $_SESSION['fullname']=$fullname; $_SESSION['is_admin']=0;
header('Location: index.php'); exit;
?>