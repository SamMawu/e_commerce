<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT o.id AS order_id, o.total_amount, o.status, o.created_at,
               p.name AS product_name, p.image, oi.quantity, oi.price
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = '$user_id' AND o.status = 'pending'
        ORDER BY o.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:#f1f5f9;
        }

        .header{
            background:#0f172a;
            color:white;
            padding:20px 40px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .header a{
            color:white;
            text-decoration:none;
            margin-left:10px;
            background:#2563eb;
            padding:10px 16px;
            border-radius:8px;
        }

        .header a:hover{
            background:#1d4ed8;
        }

        .container{
            width:95%;
            max-width:1100px;
            margin:30px auto;
            background:white;
            padding:25px;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
            color:#0f172a;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            border:1px solid #cbd5e1;
            padding:12px;
            text-align:left;
        }

        th{
            background:#e2e8f0;
        }

        img{
            width:70px;
            height:70px;
            object-fit:cover;
            border-radius:8px;
        }

        .empty{
            color:#64748b;
            font-size:18px;
            text-align:center;
            padding:30px 0;
        }

        .status{
            font-weight:bold;
            color:#2563eb;
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>My Orders</strong></div>
    <div>
        <a href="view_products.php">Products</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Pending Orders</h2>

    <?php if ($result && $result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>Image</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['order_id']; ?></td>
                    <td><img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product"></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>GHS <?php echo $row['price']; ?></td>
                    <td>GHS <?php echo $row['total_amount']; ?></td>
                    <td class="status"><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <div class="empty">No pending orders.</div>
    <?php } ?>
</div>

</body>
</html>
<?php
$conn->close();
?>