<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int) $_SESSION['user_id'];

$sql = "SELECT p.category,
        SUM(
            CASE ui.interaction_type
                WHEN 'purchase' THEN 5
                WHEN 'rate' THEN 4
                WHEN 'like' THEN 3
                WHEN 'view' THEN 1
                WHEN 'unlike' THEN -3
                WHEN 'remove_rating' THEN -4
                ELSE 0
            END
        ) AS preference_score
        FROM user_interactions ui
        JOIN products p ON ui.product_id = p.id
        WHERE ui.user_id = '$user_id'
        GROUP BY p.category
        ORDER BY preference_score DESC";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preference Scores</title>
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
        .container{
            width:95%;
            max-width:900px;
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
        .empty{
            color:#64748b;
            font-size:18px;
            text-align:center;
            padding:20px 0;
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>My Preference Scores</strong></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="view_products.php">Products</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <h2>Preferred Categories Based on Your Interactions</h2>

    <?php if ($result && $result->num_rows > 0) { ?>
        <table>
            <tr>
                <th>Category</th>
                <th>Preference Score</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo $row['preference_score']; ?></td>
                </tr>
            <?php } ?>
        </table>
    <?php } else { ?>
        <div class="empty">No interaction data yet.</div>
    <?php } ?>
</div>

</body>
</html>
<?php
$conn->close();
?>