<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    echo "Access denied.";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    if (empty($name) || empty($category) || empty($description) || empty($price) || empty($stock)) {
        echo "All fields are required.";
        exit();
    }

    if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo "Please upload a product image.";
        exit();
    }

    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];

    $upload_dir = "uploads/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $image_path = $upload_dir . time() . "_" . basename($image_name);

    if (move_uploaded_file($tmp_name, $image_path)) {
        $safe_name = $conn->real_escape_string($name);
        $safe_category = $conn->real_escape_string($category);
        $safe_description = $conn->real_escape_string($description);
        $safe_price = $conn->real_escape_string($price);
        $safe_stock = $conn->real_escape_string($stock);
        $safe_image = $conn->real_escape_string($image_path);

        $sql = "INSERT INTO products (name, category, description, price, stock, image)
                VALUES ('$safe_name', '$safe_category', '$safe_description', '$safe_price', '$safe_stock', '$safe_image')";

        if ($conn->query($sql) === TRUE) {
            echo "<!DOCTYPE html>
            <html lang='en'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>Product Added</title>
                <style>
                    body{
                        font-family:Arial, sans-serif;
                        background:#f1f5f9;
                        height:100vh;
                        display:flex;
                        justify-content:center;
                        align-items:center;
                        margin:0;
                    }

                    .box{
                        background:white;
                        padding:40px;
                        border-radius:16px;
                        box-shadow:0 5px 20px rgba(0,0,0,0.1);
                        text-align:center;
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
                        display:inline-block;
                        background:#2563eb;
                        color:white;
                        text-decoration:none;
                        padding:12px 18px;
                        border-radius:8px;
                        margin:5px;
                    }

                    a:hover{
                        background:#1d4ed8;
                    }
                </style>
            </head>
            <body>
                <div class='box'>
                    <h2>Product Added Successfully</h2>
                    <p>The product has been saved with its category.</p>
                    <a href='add_product.php'>Add Another Product</a>
                    <a href='view_products.php'>View Products</a>
                </div>
            </body>
            </html>";
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Failed to upload image.";
    }
}

$conn->close();
?>