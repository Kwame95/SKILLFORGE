<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// GOOGLE CLIENT SETUP
$client = new Google_Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);

// THIS IS THE ONLY CORRECT REDIRECT URI
$client->setRedirectUri("http://localhost/skillforge/oauth_google_callback.php");

$client->addScope("email");
$client->addScope("profile");

// STEP 1: Redirect user to Google
$authUrl = $client->createAuthUrl();
header("Location: $authUrl");
exit;
