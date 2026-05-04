<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT o.id AS order_id, o.total_amount, o.status, o.created_at,
               u.name AS user_name, u.email,
               p.name AS product_name, p.image,
               oi.quantity, oi.price
        FROM orders o
        JOIN users u ON o.user_id = u.id
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id
        ORDER BY o.id DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Orders</title>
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
            width:96%;
            max-width:1300px;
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
            vertical-align:middle;
        }

        th{
            background:#e2e8f0;
        }

        img{
            width:65px;
            height:65px;
            object-fit:cover;
            border-radius:8px;
        }

        select{
            padding:8px;
            border:1px solid #cbd5e1;
            border-radius:6px;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:9px 14px;
            border-radius:6px;
            cursor:pointer;
        }

        button:hover{
            background:#1d4ed8;
        }

        .empty{
            text-align:center;
            color:#64748b;
            padding:25px 0;
            font-size:18px;
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>Admin Orders</strong></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="add_product.php">Add Product</a>
        <a href="view_products.php">View Products</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>All Orders</h2>

    <?php if ($result && $result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Image</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row['order_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['user_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product"></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>GHS <?php echo $row['price']; ?></td>
                    <td>GHS <?php echo $row['total_amount']; ?></td>
                    <td><?php echo htmlspecialchars($row['status']); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <form action="update_order_status.php" method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $row['order_id']; ?>">
                            <select name="status" required>
                                <option value="pending" <?php if ($row['status'] == 'pending') echo 'selected'; ?>>Pending</option>
                                <option value="sold_out" <?php if ($row['status'] == 'sold_out') echo 'selected'; ?>>Sold Out</option>
                            </select>
                            <button type="submit">Save</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <div class="empty">No orders found.</div>
    <?php } ?>
</div>

</body>
</html>
<?php
$conn->close();
?>