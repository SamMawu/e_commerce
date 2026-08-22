<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Home</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f5f5f5;
            color:#111;
        }

        .top-bar{
            background:#003c3c;
            color:white;
            padding:10px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:14px;
        }

        .main-header{
            background:white;
            padding:25px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid #ddd;
        }

        .logo{
            font-size:30px;
            letter-spacing:10px;
            font-weight:bold;
        }

        .logo span{
            display:block;
            font-size:13px;
            letter-spacing:6px;
            text-align:center;
            margin-top:5px;
            font-weight:normal;
        }

        .search-box{
            width:40%;
            display:flex;
            border:1px solid #999;
            height:55px;
            align-items:center;
            padding:0 15px;
            background:white;
        }

        .search-box input{
            border:none;
            outline:none;
            width:100%;
            font-size:17px;
            padding:12px;
        }

        .icons a{
            text-decoration:none;
            color:#111;
            margin-left:20px;
            font-size:16px;
        }

        .nav{
            background:white;
            padding:15px 35px;
            display:flex;
            gap:30px;
            border-bottom:1px solid #ddd;
        }

        .nav a{
            text-decoration:none;
            color:#111;
            font-size:16px;
        }

        .nav a:hover{
            color:#c00000;
        }

        .sale{
            color:red !important;
        }

        .promo{
            background:#000;
            color:white;
            text-align:center;
            padding:10px;
            font-weight:bold;
        }

        .hero{
            height:420px;
            background:linear-gradient(rgba(0,0,0,0.35), rgba(0,0,0,0.35)),
                       url('uploads/hero.jpg');
            background-size:cover;
            background-position:center;
            display:flex;
            align-items:center;
            padding-left:8%;
            color:white;
        }

        .hero-content{
            max-width:520px;
        }

        .hero-content h1{
            font-size:45px;
            margin-bottom:20px;
        }

        .hero-content p{
            font-size:23px;
            margin-bottom:25px;
        }

        .hero-content a{
            background:white;
            color:#111;
            text-decoration:none;
            padding:14px 25px;
            font-weight:bold;
            display:inline-block;
        }

        .hero-content a:hover{
            background:#003c3c;
            color:white;
        }

        .quick-actions{
            display:flex;
            justify-content:center;
            gap:25px;
            padding:35px;
            background:white;
        }

        .quick-actions a{
            text-decoration:none;
            background:#003c3c;
            color:white;
            padding:15px 35px;
            border-radius:4px;
            font-weight:bold;
        }

        .quick-actions a:hover{
            background:#005f5f;
        }

        @media(max-width:900px){
            .main-header{
                flex-direction:column;
                gap:20px;
            }

            .search-box{
                width:100%;
            }

            .nav{
                overflow-x:auto;
                white-space:nowrap;
            }

            .hero{
                height:350px;
                padding:30px;
            }

            .hero-content h1{
                font-size:34px;
            }
        }
    </style>
</head>
<body>

<div class="top-bar">
    <div>NEVER MISS OUR BEST DEALS</div>
    <div>
        <span>My Account</span> &nbsp; | &nbsp;
        <span>Help</span> &nbsp; | &nbsp;
        <span>Our Store</span>
    </div>
</div>

<div class="main-header">
    <div class="logo">
        ECOMMERCE
        <span>SMART SHOPPING</span>
    </div>

    <div class="search-box">
        🔍
        <input type="text" placeholder="Search product or brand">
    </div>

    <div class="icons">
        <a href="login.php">Sign in</a>
        <a href="signup.php">Account</a>
        <a href="#">♡</a>
        <a href="#">🛒</a>
    </div>
</div>

<div class="nav">
    <a href="#">Fashion</a>
    <a href="#">Phones</a>
    <a href="#">Computers</a>
    <a href="#">Electronics</a>
    <a href="#">Beauty</a>
    <a href="#">Sports</a>
    <a href="#">Books</a>
    <a href="#">Home Appliances</a>
    <a href="#" class="sale">Sale & Offers</a>
</div>

<div class="promo">
    Shop smart with personalized product recommendations powered by AHCF
</div>

<div class="hero">
    <div class="hero-content">
        <h1>Discover Products Made For You</h1>
        <p>Get smart recommendations based on your likes, ratings, views and purchases.</p>
        <a href="signup.php">Start Shopping</a>
    </div>
</div>

<div class="quick-actions">
    <a href="signup.php">Create Account</a>
    <a href="login.php">Sign In</a>
</div>

</body>
</html>