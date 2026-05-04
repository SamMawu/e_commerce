<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user';

    $check_email = "SELECT id FROM users WHERE email = '$email'";
    $result = $conn->query($check_email);

    if (!$result) {
        die("Query failed: " . $conn->error);
    }

    if ($result->num_rows > 0) {
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Signup Error</title>
            <style>
                body{
                    font-family:Arial, sans-serif;
                    background:#f1f5f9;
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    height:100vh;
                    margin:0;
                }
                .box{
                    background:white;
                    padding:40px;
                    border-radius:16px;
                    box-shadow:0 5px 20px rgba(0,0,0,0.1);
                    text-align:center;
                    max-width:450px;
                }
                h2{
                    color:#0f172a;
                    margin-bottom:15px;
                }
                p{
                    color:#475569;
                    margin-bottom:20px;
                }
                a{
                    text-decoration:none;
                    background:#2563eb;
                    color:white;
                    padding:12px 18px;
                    border-radius:8px;
                    display:inline-block;
                }
            </style>
        </head>
        <body>
            <div class='box'>
                <h2>Email Already Exists</h2>
                <p>Please use a different email address.</p>
                <a href='signup.php'>Go Back</a>
            </div>
        </body>
        </html>";
        exit();
    }

    $sql = "INSERT INTO users (name, email, password, role)
            VALUES ('$name', '$email', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "<!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Signup Successful</title>
            <style>
                body{
                    font-family:Arial, sans-serif;
                    background:#f1f5f9;
                    display:flex;
                    justify-content:center;
                    align-items:center;
                    height:100vh;
                    margin:0;
                }
                .box{
                    background:white;
                    padding:40px;
                    border-radius:16px;
                    box-shadow:0 5px 20px rgba(0,0,0,0.1);
                    text-align:center;
                    max-width:450px;
                }
                h2{
                    color:#0f172a;
                    margin-bottom:15px;
                }
                p{
                    color:#475569;
                    margin-bottom:20px;
                }
                a{
                    text-decoration:none;
                    background:#2563eb;
                    color:white;
                    padding:12px 18px;
                    border-radius:8px;
                    display:inline-block;
                }
            </style>
        </head>
        <body>
            <div class='box'>
                <h2>Signup Successful</h2>
                <p>Your account has been created successfully. You can now sign in.</p>
                <a href='login.php'>Go to Login</a>
            </div>
        </body>
        </html>";
    } else {
        die("Error: " . $conn->error);
    }
}

$conn->close();
?>