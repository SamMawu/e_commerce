<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Sign Up</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg, #0f172a, #1d4ed8, #38bdf8);
            padding:20px;
        }

        .form-box{
            background:#ffffff;
            width:100%;
            max-width:430px;
            padding:40px;
            border-radius:20px;
            box-shadow:0 10px 30px rgba(0,0,0,0.25);
        }

        h2{
            text-align:center;
            margin-bottom:10px;
            color:#0f172a;
        }

        .subtitle{
            text-align:center;
            color:#64748b;
            margin-bottom:25px;
            font-size:15px;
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
            outline:none;
        }

        input:focus{
            border-color:#2563eb;
        }

        button{
            width:100%;
            padding:14px;
            border:none;
            background:#2563eb;
            color:white;
            border-radius:10px;
            font-size:17px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            background:#1d4ed8;
        }

        .link{
            text-align:center;
            margin-top:18px;
            color:#475569;
        }

        .link a{
            text-decoration:none;
            color:#2563eb;
            font-weight:bold;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Create Account</h2>
        <p class="subtitle">Sign up to view and buy available products</p>

        <form action="signup_process.php" method="POST">
            <label for="name">Full Name</label>
            <input type="text" name="name" id="name" required>

            <label for="email">Email Address</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Sign Up</button>
        </form>

        <div class="link">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>
</body>
</html>