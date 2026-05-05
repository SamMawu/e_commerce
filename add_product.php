<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "Access denied. Please log in as admin.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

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
            margin-left:10px;
            background:#2563eb;
            padding:10px 18px;
            border-radius:8px;
        }

        .header a:hover{
            background:#1d4ed8;
        }

        .container{
            max-width:650px;
            margin:40px auto;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
            color:#0f172a;
            text-align:center;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-weight:bold;
            color:#334155;
        }

        input, textarea, select{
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
    </style>
</head>

<body>

<div class="header">
    <div><strong>Admin Panel</strong></div>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="view_products.php">View Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Add New Product</h2>

    <form action="save_product.php" method="POST" enctype="multipart/form-data">

        <label>Product Name</label>
        <input type="text" name="name" required>

        <label>Product Category</label>
        <select name="category" required>
            <option value="">Select Category</option>
            <option value="Electronics">Electronics</option>
            <option value="Fashion">Fashion</option>
            <option value="Shoes">Shoes</option>
            <option value="Phones">Phones</option>
            <option value="Computers">Computers</option>
            <option value="Accessories">Accessories</option>
            <option value="Home Appliances">Home Appliances</option>
            <option value="Beauty Products">Beauty Products</option>
            <option value="Sports">Sports</option>
            <option value="Books">Books</option>
        </select>

        <label>Description</label>
        <textarea name="description" rows="4" required></textarea>

        <label>Price</label>
        <input type="number" step="0.01" name="price" required>

        <label>Stock</label>
        <input type="number" name="stock" required>

        <label>Product Image</label>
        <input type="file" name="image" accept="image/*" required>

        <button type="submit">Save Product</button>
    </form>
</div>

</body>
</html>