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

$sql = "DELETE FROM product_likes WHERE user_id = '$user_id' AND product_id = '$product_id'";

if ($conn->query($sql) === TRUE) {
    $log_sql = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'unlike')";
    $conn->query($log_sql);

    header("Location: product_details.php?id=$product_id&message=unliked");
    exit();
} else {
    die("Error removing like: " . $conn->error);
}

$conn->close();
?>