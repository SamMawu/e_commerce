<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("You must log in first.");
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request method.");
}

if (!isset($_POST['product_id'])) {
    die("Product ID is missing.");
}

$user_id = (int) $_SESSION['user_id'];
$product_id = (int) $_POST['product_id'];

if ($product_id <= 0) {
    die("Invalid product ID.");
}

$check_sql = "SELECT id FROM product_ratings WHERE user_id = '$user_id' AND product_id = '$product_id'";
$check_result = $conn->query($check_sql);

if (!$check_result) {
    die("Check query failed: " . $conn->error);
}

if ($check_result->num_rows == 0) {
    header("Location: product_details.php?id=$product_id&message=no_rating_found");
    exit();
}

$delete_sql = "DELETE FROM product_ratings WHERE user_id = '$user_id' AND product_id = '$product_id'";

if ($conn->query($delete_sql) === TRUE) {
    $log_sql = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'remove_rating')";
    $conn->query($log_sql);

    header("Location: product_details.php?id=$product_id&message=rating_removed");
    exit();
} else {
    die("Error removing rating: " . $conn->error);
}

$conn->close();
?>