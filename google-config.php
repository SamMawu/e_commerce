<?php
require_once 'vendor/autoload.php';

$client = new Google_Client();

// 🔑 Replace these with your real values from Google Console
$client->setClientId('YOUR_CLIENT_ID_HERE');
$client->setClientSecret('YOUR_CLIENT_SECRET_HERE');

// ✅ Your correct redirect URI
$client->setRedirectUri('http://localhost/e_commerce/google-callback.php');

// Permissions
$client->addScope("email");
$client->addScope("profile");
?>