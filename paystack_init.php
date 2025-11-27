<?php
require 'config.php';

if(!is_logged_in()){
    header("Location: login.php");
    exit;
}

$conn = db();
$uid = $_SESSION['user_id'];

// Get user email
$userRow = $conn->query("SELECT email FROM users WHERE id=$uid")->fetch_assoc();
$email = $userRow && !empty($userRow['email']) ? $userRow['email'] : "guest@example.com";

// Get amount
$amount = floatval($_POST['amount'] ?? 0);

// Detect checkout type
$singleCourseId = intval($_POST['single_course'] ?? 0);
$cartMode = isset($_POST['cart']);

// Save to session for callback
$_SESSION['pay_mode'] = $singleCourseId > 0 ? "single" : "cart";
$_SESSION['pay_single_course'] = $singleCourseId;
$_SESSION['pay_user_id'] = $uid;

// Convert to pesewas
$amountPesewas = intval($amount * 100);

$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/initialize",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST => "POST",
    CURLOPT_POSTFIELDS => json_encode([
        "email" => $email,
        "amount" => $amountPesewas,
        "callback_url" => "http://localhost/skillforge/paystack_callback.php"
    ]),
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer " . PAYSTACK_SECRET,
        "Content-Type: application/json"
    ]
]);

$response = curl_exec($curl);
$error = curl_error($curl);
curl_close($curl);

if($error){
    echo "Curl error: " . $error;
    exit;
}

$res = json_decode($response, true);

if(isset($res['data']['authorization_url'])){
    header("Location: " . $res['data']['authorization_url']);
    exit;
}

echo "Payment initialization failed.";
?>
