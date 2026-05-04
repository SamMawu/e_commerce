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
$rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;

if ($product_id <= 0) {
    die("Invalid product.");
}

if ($rating < 1 || $rating > 5) {
    die("Rating must be between 1 and 5.");
}

$check_product = "SELECT id FROM products WHERE id = '$product_id'";
$product_result = $conn->query($check_product);

if (!$product_result || $product_result->num_rows == 0) {
    die("Product not found.");
}

$check_rating = "SELECT id FROM product_ratings WHERE user_id = '$user_id' AND product_id = '$product_id'";
$rating_result = $conn->query($check_rating);

if ($rating_result && $rating_result->num_rows > 0) {
    $sql = "UPDATE product_ratings
            SET rating = '$rating', created_at = CURRENT_TIMESTAMP
            WHERE user_id = '$user_id' AND product_id = '$product_id'";
} else {
    $sql = "INSERT INTO product_ratings (user_id, product_id, rating)
            VALUES ('$user_id', '$product_id', '$rating')";
}

if ($conn->query($sql) === TRUE) {
    $log_sql = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'rate')";
    $conn->query($log_sql);

    header("Location: product_details.php?id=$product_id&message=rated");
    exit();
} else {
    die("Error rating product: " . $conn->error);
}

$conn->close();
?>