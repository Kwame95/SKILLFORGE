<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASS','');
define('DB_NAME','skillforge_clone');
define('PAYSTACK_SECRET','sk_test_e46708f208afad0b678d4946387b1aea21b0930e');
define('FB_APP_ID','854030340631565');
define('FB_APP_SECRET','65b28ad3f4540aa4774d4d924b732c4d');
define('GOOGLE_CLIENT_ID','134202409787-tc3uk4bbfqgsu7v0qmehtfnc2kq0bil5.apps.googleusercontent.com');
define('GOOGLE_CLIENT_SECRET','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');
function db(){ $c=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME); if($c->connect_error) die('DB Error: '.$c->connect_error); return $c; }
function is_logged_in(){ return isset($_SESSION['user_id']); }
?>