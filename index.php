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
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg, #0f172a, #1d4ed8, #38bdf8);
        }

        .container{
            background:#ffffff;
            padding:50px 40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
            text-align:center;
            width:400px;
        }

        h1{
            color:#0f172a;
            margin-bottom:15px;
        }

        p{
            color:#475569;
            margin-bottom:30px;
            font-size:16px;
        }

        .btn{
            display:block;
            width:100%;
            padding:14px;
            margin:10px 0;
            text-decoration:none;
            border-radius:10px;
            font-size:18px;
            font-weight:bold;
            transition:0.3s;
        }

        .signup{
            background:#2563eb;
            color:white;
        }

        .signup:hover{
            background:#1d4ed8;
        }

        .signin{
            background:#0f172a;
            color:white;
        }

        .signin:hover{
            background:#020617;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to E-Commerce</h1>
        <p>Your smart shopping and recommendation platform</p>

        <a href="signup.php" class="btn signup">Sign Up</a>
        <a href="login.php" class="btn signin">Sign In</a>
    </div>
</body>
</html>