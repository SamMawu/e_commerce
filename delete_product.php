<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    die("Product ID missing.");
}

$product_id = (int) $_GET['id'];

$sql = "UPDATE products SET status = 'removed' WHERE id = '$product_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: view_products.php?message=product_removed");
    exit();
} else {
    die("Error removing product: " . $conn->error);
}

$conn->close();
?>