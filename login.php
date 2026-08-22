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
    <title>Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            min-height:100vh;
            background:linear-gradient(135deg, #003c3c, #0f172a, #1e3a8a);
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .login-wrapper{
            width:100%;
            max-width:950px;
            background:white;
            display:grid;
            grid-template-columns:1fr 1fr;
            border-radius:24px;
            overflow:hidden;
            box-shadow:0 25px 60px rgba(0,0,0,0.35);
        }

        .brand-side{
            background:linear-gradient(rgba(0,60,60,0.85), rgba(15,23,42,0.85)),
                       url('uploads/hero.jpg');
            background-size:cover;
            background-position:center;
            padding:50px;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }

        .brand-side h1{
            font-size:42px;
            letter-spacing:5px;
            margin-bottom:15px;
        }

        .brand-side p{
            font-size:18px;
            line-height:1.7;
            color:#e2e8f0;
        }

        .form-side{
            padding:50px 45px;
        }

        .form-side h2{
            font-size:32px;
            color:#0f172a;
            margin-bottom:10px;
        }

        .subtitle{
            color:#64748b;
            margin-bottom:30px;
            line-height:1.6;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#334155;
        }

        input{
            width:100%;
            padding:14px;
            border:1px solid #cbd5e1;
            border-radius:12px;
            margin-bottom:20px;
            font-size:15px;
            outline:none;
        }

        input:focus{
            border-color:#003c3c;
            box-shadow:0 0 0 3px rgba(0,60,60,0.15);
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            background:#003c3c;
            color:white;
            border-radius:12px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#005858;
            transform:translateY(-2px);
        }

        .links{
            text-align:center;
            margin-top:22px;
            color:#64748b;
        }

        .links a{
            color:#003c3c;
            text-decoration:none;
            font-weight:bold;
        }

        .home-link{
            display:inline-block;
            margin-top:18px;
            color:#2563eb;
            text-decoration:none;
            font-weight:bold;
        }

        @media(max-width:800px){
            .login-wrapper{
                grid-template-columns:1fr;
            }

            .brand-side{
                padding:35px;
                text-align:center;
            }

            .brand-side h1{
                font-size:32px;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="brand-side">
        <h1>ECOMMERCE</h1>
        <p>
            Sign in to access smart product recommendations powered by Adaptive Hybrid Collaborative Filtering.
        </p>
    </div>

    <div class="form-side">
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to continue shopping and receive personalized product recommendations.</p>

        <form action="login_process.php" method="POST">
            <label>Email Address</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Sign In</button>
        </form>

        <div class="links">
            Do not have an account? <a href="signup.php">Create Account</a><br>
            <a class="home-link" href="index.php">Back to Home</a>
        </div>
    </div>
</div>

</body>
</html>