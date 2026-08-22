<?php
session_start();

require_once 'db.php'; // your database connection
require_once 'google-config.php'; // google config file

if (isset($_GET['code'])) {

    // Get token from Google
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    if (!isset($token['error'])) {

        $client->setAccessToken($token['access_token']);

        // Get user info
        $google_service = new Google_Service_Oauth2($client);
        $google_user = $google_service->userinfo->get();

        $google_id = $google_user->id;
        $name = $google_user->name;
        $email = $google_user->email;
        $picture = $google_user->picture;

        // Check if user already exists
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {

            // Existing user
            $user = $result->fetch_assoc();

            // Update Google info (optional but recommended)
            $update = $conn->prepare("UPDATE users SET google_id=?, profile_picture=?, login_type='google' WHERE email=?");
            $update->bind_param("sss", $google_id, $picture, $email);
            $update->execute();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

        } else {

            // New user → auto create account
            $role = "user";

            $insert = $conn->prepare("INSERT INTO users 
                (name, email, google_id, profile_picture, login_type, role) 
                VALUES (?, ?, ?, ?, 'google', ?)");

            $insert->bind_param("sssss", $name, $email, $google_id, $picture, $role);
            $insert->execute();

            $_SESSION['user_id'] = $conn->insert_id;
            $_SESSION['user_name'] = $name;
            $_SESSION['role'] = $role;
        }

        // Redirect after login
        header("Location: view_products.php");
        exit();
    }
}

// If something fails
header("Location: login.php");
exit();
?>