<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = db();

// FACEBOOK APP KEYS
$fb = new Facebook\Facebook([
    'app_id' => '854030340631565',
    'app_secret' => '65b28ad3f4540aa4774d4d924b732c4d',
    'default_graph_version' => 'v17.0',
]);

$helper = $fb->getRedirectLoginHelper();

// STEP 1 → If no "code", redirect to Facebook
if (!isset($_GET['code'])) {

    $permissions = ['email'];

    $loginUrl = $helper->getLoginUrl(
        'http://localhost/skillforge/oauth_fb.php',
        $permissions
    );

    header("Location: " . $loginUrl);
    exit;
}

try {
    // STEP 2 → Coming back from Facebook
    $accessToken = $helper->getAccessToken();
} catch (Exception $e) {
    die("Facebook OAuth Error: " . $e->getMessage());
}

if (!$accessToken) {
    die("Login failed: No access token.");
}

try {
    $response = $fb->get('/me?fields=id,name,email', $accessToken);
    $fbUser = $response->getGraphUser();
} catch (Exception $e) {
    die("Facebook graph error: " . $e->getMessage());
}

$email = $fbUser['email'];
$fullname = $fbUser['name'];

if (!$email) {
    die("Facebook did not return your email. Cannot continue.");
}

// CHECK IF USER EXISTS
$stmt = $conn->prepare("SELECT id, fullname, is_admin FROM users WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows) {
    // LOGIN
    $row = $res->fetch_assoc();

    $_SESSION['user_id'] = $row['id'];
    $_SESSION['fullname'] = $row['fullname'];
    $_SESSION['is_admin'] = $row['is_admin'];

} else {
    // NEW USER → CREATE ACCOUNT
    $randomPass = password_hash(uniqid(), PASSWORD_DEFAULT);
    $username = explode("@", $email)[0];

    $stmt = $conn->prepare(
        "INSERT INTO users (fullname, username, email, password, is_admin)
         VALUES (?, ?, ?, ?, 0)"
    );
    $stmt->bind_param("ssss", $fullname, $username, $email, $randomPass);
    $stmt->execute();

    $new_id = $conn->insert_id;

    $_SESSION['user_id'] = $new_id;
    $_SESSION['fullname'] = $fullname;
    $_SESSION['is_admin'] = 0;
}

header("Location: index.php");
exit;
