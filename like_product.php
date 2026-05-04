<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: view_products.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = isset($_POST['product_id']) ? (int) $_POST['product_id'] : 0;

if ($product_id <= 0) {
    die("Invalid product.");
}

$check_product = "SELECT id FROM products WHERE id = '$product_id'";
$product_result = $conn->query($check_product);

if (!$product_result || $product_result->num_rows == 0) {
    die("Product not found.");
}

$check_like = "SELECT id FROM product_likes WHERE user_id = '$user_id' AND product_id = '$product_id'";
$like_result = $conn->query($check_like);

if ($like_result && $like_result->num_rows > 0) {
    header("Location: product_details.php?id=$product_id&message=already_liked");
    exit();
}

$sql = "INSERT INTO product_likes (user_id, product_id) VALUES ('$user_id', '$product_id')";

if ($conn->query($sql) === TRUE) {
    $log_sql = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'like')";
    $conn->query($log_sql);

    header("Location: product_details.php?id=$product_id&message=liked");
    exit();
} else {
    die("Error liking product: " . $conn->error);
}

$conn->close();
?>