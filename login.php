<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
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

        .form-box{
            background:#fff;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
            width:420px;
        }

        h2{
            text-align:center;
            margin-bottom:25px;
            color:#0f172a;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
            color:#334155;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:18px;
            border:1px solid #cbd5e1;
            border-radius:10px;
            font-size:15px;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            background:#0f172a;
            color:white;
            border-radius:10px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#020617;
        }

        .link{
            text-align:center;
            margin-top:15px;
        }

        .link a{
            text-decoration:none;
            color:#2563eb;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Sign In</h2>

        <form action="login_process.php" method="POST">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Sign In</button>
        </form>

        <div class="link">
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </div>
    </div>
</body>
</html>