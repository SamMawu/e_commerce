<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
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

        .container{
            width:95%;
            max-width:720px;
            margin:40px auto;
        }

        .form-card{
            background:white;
            padding:35px;
            border:1px solid #ddd;
            box-shadow:0 4px 18px rgba(0,0,0,0.08);
        }

        h2{
            font-size:30px;
            font-weight:500;
            margin-bottom:10px;
            color:#111;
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

        input, textarea, select{
            width:100%;
            padding:14px;
            margin-bottom:20px;
            border:1px solid #aaa;
            font-size:15px;
            outline:none;
            background:white;
        }

        input:focus, textarea:focus, select:focus{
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

        .back-link{
            display:inline-block;
            margin-top:18px;
            color:#003c3c;
            text-decoration:underline;
            font-weight:bold;
        }

        @media(max-width:800px){
            .top-bar, .main-header{
                flex-direction:column;
                gap:12px;
                text-align:center;
            }

            .header-icons a{
                display:inline-block;
                margin:6px;
            }
        }
    </style>
</head>

<body>

<div class="top-bar">
    <div>ADMIN PRODUCT MANAGEMENT</div>
    <div>
        <a href="view_products.php">Products</a>
        <a href="admin_orders.php">Manage Orders</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main-header">
    <div class="logo">
        ECOMMERCE
        <span>ADMIN PANEL</span>
    </div>

    <div class="header-icons">
        <a href="view_products.php">View Products</a>
        <a href="admin_orders.php">Orders</a>
        <a href="dashboard.php">Account</a>
    </div>
</div>

<div class="promo">
    Add categorized products so users can filter and receive better AHCF recommendations
</div>

<div class="container">
    <div class="form-card">
        <h2>Add New Product</h2>
        <p class="subtitle">
            Enter product details carefully. The selected category will be used for filtering and recommendation scoring.
        </p>

        <form action="save_product.php" method="POST" enctype="multipart/form-data">
            <label>Product Name</label>
            <input type="text" name="name" placeholder="Enter product name" required>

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
            <textarea name="description" rows="5" placeholder="Describe the product" required></textarea>

            <label>Price</label>
            <input type="number" step="0.01" name="price" placeholder="Enter price" required>

            <label>Stock</label>
            <input type="number" name="stock" placeholder="Enter stock quantity" required>

            <label>Product Image</label>
            <input type="file" name="image" accept="image/*" required>

            <button type="submit">Save Product</button>
        </form>

        <a class="back-link" href="view_products.php">Back to products</a>
    </div>
</div>

</body>
</html>