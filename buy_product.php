<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("You must login first.");
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Invalid request method.");
}

if (!isset($_POST['product_id']) || !isset($_POST['quantity'])) {
    die("Missing product or quantity.");
}

$user_id = (int) $_SESSION['user_id'];
$product_id = (int) $_POST['product_id'];
$quantity = (int) $_POST['quantity'];

if ($quantity <= 0) {
    die("Invalid quantity.");
}

$product_sql = "SELECT * FROM products WHERE id = '$product_id'";
$product_result = $conn->query($product_sql);

if (!$product_result) {
    die("Product query failed: " . $conn->error);
}

if ($product_result->num_rows == 0) {
    die("Product not found.");
}

$product = $product_result->fetch_assoc();
$stock = (int) $product['stock'];
$price = (float) $product['price'];

if ($stock < $quantity) {
    die("Not enough stock available. <a href='product_details.php?id=$product_id'>Go back</a>");
}

$total_amount = $price * $quantity;

$order_sql = "INSERT INTO orders (user_id, total_amount, status)
              VALUES ('$user_id', '$total_amount', 'pending')";

if (!$conn->query($order_sql)) {
    die("Order creation failed: " . $conn->error);
}

$order_id = $conn->insert_id;

$item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price)
             VALUES ('$order_id', '$product_id', '$quantity', '$price')";

if (!$conn->query($item_sql)) {
    die("Order item creation failed: " . $conn->error);
}

$new_stock = $stock - $quantity;
$update_stock_sql = "UPDATE products SET stock = '$new_stock' WHERE id = '$product_id'";

if (!$conn->query($update_stock_sql)) {
    die("Stock update failed: " . $conn->error);
}

$interaction_sql = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                    VALUES ('$user_id', '$product_id', 'purchase')";

if (!$conn->query($interaction_sql)) {
    die("Interaction save failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Successful</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f1f5f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .box{
            background:white;
            padding:40px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            text-align:center;
            max-width:500px;
        }

        h2{
            color:#0f172a;
            margin-bottom:15px;
        }

        p{
            color:#475569;
            margin-bottom:20px;
            font-size:17px;
        }

        a{
            display:inline-block;
            text-decoration:none;
            background:#2563eb;
            color:white;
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
    <div class="box">
        <h2>Purchase Successful</h2>
        <p>Your order has been placed successfully.</p>
        <a href="my_orders.php">View My Orders</a>
        <a href="view_products.php">Continue Shopping</a>
    </div>
</body>
</html>
<?php
$conn->close();
?>