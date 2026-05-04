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

    $image_name = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $upload_dir = "uploads/";
    $image_path = $upload_dir . time() . "_" . basename($image_name);

    if (move_uploaded_file($tmp_name, $image_path)) {
        $sql = "INSERT INTO products (name, category, description, price, stock, image)
                VALUES ('$name', '$category', '$description', '$price', '$stock', '$image_path')";

        if ($conn->query($sql) === TRUE) {
            echo "Product added successfully. <a href='view_products.php'>View Products</a>";
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Failed to upload image.";
    }
}

$conn->close();
?>