<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['name'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f1f5f9;
        }

        .header{
            background:#0f172a;
            color:white;
            padding:20px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header a{
            color:white;
            text-decoration:none;
            background:#2563eb;
            padding:10px 18px;
            border-radius:8px;
        }

        .header a:hover{
            background:#1d4ed8;
        }

        .content{
            max-width:900px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h1{
            color:#0f172a;
            margin-bottom:10px;
        }

        p{
            color:#475569;
            margin-bottom:15px;
            font-size:18px;
        }

        .card{
            margin-top:25px;
            padding:20px;
            background:#e2e8f0;
            border-radius:12px;
        }

        .card h3{
            margin-bottom:10px;
            color:#1e293b;
        }

        .card a{
            display:block;
            margin:8px 0;
            text-decoration:none;
            color:#2563eb;
            font-weight:bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <div><strong>E-Commerce Dashboard</strong></div>
        <a href="logout.php">Logout</a>
    </div>

    <div class="content">
        <h1>Welcome, <?php echo htmlspecialchars($name); ?>!</h1>
        <p>Your role is: <strong><?php echo htmlspecialchars($role); ?></strong></p>

        <div class="card">
            <h3>Account Information</h3>
            <p>User ID: <?php echo $_SESSION['user_id']; ?></p>
            <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
        </div>

        <?php if ($role == 'admin') { ?>
            <div class="card">
                <h3>Admin Section</h3>
                <a href="add_product.php">➕ Add Product</a>
                <a href="view_products.php">📦 View Products</a>
                <a href="admin_orders.php">🧾 Manage Orders</a>
            </div>
        <?php } else { ?>
            <div class="card">
                <h3>User Section</h3>
                <a href="view_products.php">🛍 Browse Products</a>
                <a href="my_orders.php">📦 My Orders</a>
                <a href="preference_scores.php">🤖 My Preference Scores</a>
            </div>
        <?php } ?>
    </div>
</body>
</html>