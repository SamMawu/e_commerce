<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: admin_orders.php");
    exit();
}

$order_id = (int) $_POST['order_id'];
$status = $_POST['status'];

if ($status != 'pending' && $status != 'sold_out') {
    die("Invalid status.");
}

$sql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";

if ($conn->query($sql) === TRUE) {
    header("Location: admin_orders.php");
    exit();
} else {
    die("Error updating order: " . $conn->error);
}

$conn->close();
?>