<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: view_products.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            min-height:100vh;
            background:#f6f6f4;
            color:#111;
        }

        .top-bar{
            background:#003c3c;
            color:white;
            padding:10px 35px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:14px;
            letter-spacing:1px;
        }

        .top-bar a{
            color:white;
            text-decoration:none;
            margin-left:18px;
        }

        .main-header{
            background:white;
            padding:25px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid #e5e5e5;
        }

        .logo{
            font-size:28px;
            letter-spacing:9px;
            font-weight:bold;
            color:#111;
        }

        .logo span{
            display:block;
            font-size:12px;
            letter-spacing:5px;
            text-align:center;
            margin-top:5px;
            font-weight:normal;
        }

        .header-icons a{
            text-decoration:none;
            color:#111;
            margin-left:20px;
            font-size:16px;
        }

        .promo{
            background:#000;
            color:white;
            text-align:center;
            padding:10px;
            font-weight:bold;
        }

        .page{
            width:95%;
            max-width:1050px;
            margin:45px auto;
            display:grid;
            grid-template-columns:1fr 1fr;
            background:white;
            border:1px solid #ddd;
            box-shadow:0 6px 22px rgba(0,0,0,0.09);
        }

        .info-side{
            background:linear-gradient(rgba(0,60,60,0.85), rgba(0,0,0,0.65)),
                       url('uploads/hero.jpg');
            background-size:cover;
            background-position:center;
            color:white;
            padding:55px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .info-side h1{
            font-size:42px;
            margin-bottom:18px;
            letter-spacing:3px;
        }

        .info-side p{
            font-size:18px;
            line-height:1.7;
            color:#e5e7eb;
        }

        .form-side{
            padding:50px;
        }

        .form-side h2{
            font-size:32px;
            font-weight:500;
            margin-bottom:10px;
        }

        .subtitle{
            color:#555;
            margin-bottom:28px;
            line-height:1.6;
        }

        label{
            display:block;
            font-weight:bold;
            margin-bottom:8px;
            color:#222;
        }

        input{
            width:100%;
            padding:14px;
            margin-bottom:20px;
            border:1px solid #aaa;
            font-size:15px;
            outline:none;
            background:white;
        }

        input:focus{
            border-color:#003c3c;
        }

        button{
            width:100%;
            background:#003c3c;
            color:white;
            padding:15px;
            border:none;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#005858;
        }

        .links{
            margin-top:22px;
            text-align:center;
            color:#555;
        }

        .links a{
            color:#003c3c;
            text-decoration:underline;
            font-weight:bold;
        }

        @media(max-width:850px){
            .top-bar, .main-header{
                flex-direction:column;
                gap:12px;
                text-align:center;
            }

            .page{
                grid-template-columns:1fr;
            }

            .info-side, .form-side{
                padding:35px;
            }

            .info-side h1{
                font-size:32px;
            }
        }
    </style>
</head>

<body>

<div class="top-bar">
    <div>CREATE YOUR SMART SHOPPING ACCOUNT</div>
    <div>
        <a href="index.php">Home</a>
        <a href="login.php">Sign In</a>
    </div>
</div>

<div class="main-header">
    <div class="logo">
        ECOMMERCE
        <span>SMART SHOPPING</span>
    </div>

    <div class="header-icons">
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</div>

<div class="promo">
    Sign up to receive product recommendations based on your views, likes, ratings and purchases
</div>

<div class="page">
    <div class="info-side">
        <h1>SHOP SMARTER</h1>
        <p>
            Create an account and let the AHCF system learn your interests to recommend products that match your taste.
        </p>
    </div>

    <div class="form-side">
        <h2>Create Account</h2>
        <p class="subtitle">Join the platform and start receiving personalized product recommendations.</p>

        <form action="signup_process.php" method="POST">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email address" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Create a password" required>

            <button type="submit">Create Account</button>
        </form>

        <div class="links">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>
</div>

</body>
</html>