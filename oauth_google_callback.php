<?php
require 'config.php';
$conn = db();
$code = $_GET['code'] ?? '';
if(!$code) { echo 'No code'; exit; }
$redirect = 'http://' . $_SERVER['HTTP_HOST'] . '/skillforge/oauth_google_callback.php';
$curl = curl_init();
$post = [
  'code'=>$code,
  'client_id'=>GOOGLE_CLIENT_ID,
  'client_secret'=>GOOGLE_CLIENT_SECRET,
  'redirect_uri'=>$redirect,
  'grant_type'=>'authorization_code'
];
curl_setopt_array($curl, [
  CURLOPT_URL=>'https://oauth2.googleapis.com/token',
  CURLOPT_POST=>true,
  CURLOPT_POSTFIELDS=>http_build_query($post),
  CURLOPT_RETURNTRANSFER=>true
]);
$res = curl_exec($curl);
$json = json_decode($res, true);
$access_token = $json['access_token'] ?? '';
if(!$access_token) { echo 'Token error'; exit; }
// get userinfo
$curl = curl_init();
curl_setopt_array($curl, [CURLOPT_URL=>'https://www.googleapis.com/oauth2/v2/userinfo', CURLOPT_HTTPHEADER=>['Authorization: Bearer '.$access_token], CURLOPT_RETURNTRANSFER=>true]);
$info = json_decode(curl_exec($curl), true);
$email = $info['email'] ?? null;
$oauth_id = $info['id'] ?? null;
$fullname = $info['name'] ?? $email;
if(!$email){ echo 'No email'; exit; }
// upsert user
$stmt = $conn->prepare("SELECT id FROM users WHERE oauth_provider='google' AND oauth_id=? LIMIT 1");
$stmt->bind_param('s',$oauth_id); $stmt->execute(); $r=$stmt->get_result();
if($r->num_rows){
    $u=$r->fetch_assoc();
    $uid=$u['id'];
} else {
    $stmt = $conn->prepare("INSERT INTO users (fullname,email,username,oauth_provider,oauth_id) VALUES (?,?,?,?,?)");
    $username = preg_replace('/\W+/', '_', strtolower($email));
    $stmt->bind_param('sssss',$fullname,$email,$username,$provider,$oauth_id);
    $provider='google';
    $stmt->execute();
    $uid = $conn->insert_id;
}
session_start(); $_SESSION['user_id']=$uid; $_SESSION['fullname']=$fullname; $_SESSION['is_admin']=0;
header('Location: index.php');
exit;
?>