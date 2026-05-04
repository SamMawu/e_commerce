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

/*
|--------------------------------------------------------------------------
| STEP 1: USER CATEGORY PREFERENCE SCORES
|--------------------------------------------------------------------------
*/
$pref_sql = "
    SELECT
        p.category,
        SUM(
            (
                CASE ui.interaction_type
                    WHEN 'purchase' THEN 5
                    WHEN 'rate' THEN 4
                    WHEN 'like' THEN 3
                    WHEN 'view' THEN 1
                    WHEN 'unlike' THEN -3
                    WHEN 'remove_rating' THEN -4
                    ELSE 0
                END
            ) *
            (
                CASE
                    WHEN DATEDIFF(CURDATE(), DATE(ui.created_at)) <= 7 THEN 1.0
                    WHEN DATEDIFF(CURDATE(), DATE(ui.created_at)) <= 30 THEN 0.7
                    ELSE 0.4
                END
            )
        ) AS score
    FROM user_interactions ui
    JOIN products p ON ui.product_id = p.id
    WHERE ui.user_id = '$user_id'
    GROUP BY p.category
";

$pref_result = $conn->query($pref_sql);

$category_scores = [];
if ($pref_result && $pref_result->num_rows > 0) {
    while ($row = $pref_result->fetch_assoc()) {
        $category_scores[$row['category']] = (float)$row['score'];
    }
}

/*
|--------------------------------------------------------------------------
| STEP 2: ALL PRODUCTS WITH LIKES AND RATINGS
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        p.*,
        COALESCE((SELECT COUNT(*) FROM product_likes WHERE product_id = p.id), 0) AS likes,
        COALESCE((SELECT ROUND(AVG(rating),1) FROM product_ratings WHERE product_id = p.id), 0) AS rating
    FROM products p
    ORDER BY p.id DESC
";

$result = $conn->query($sql);

$recommended = [];
$all_products = [];

if ($result && $result->num_rows > 0) {
    while ($p = $result->fetch_assoc()) {
        $category_score = $category_scores[$p['category']] ?? 0;
        $rating_score = (float)$p['rating'];
        $likes_score = min((int)$p['likes'], 10) * 0.2;

        $final_score = round(($category_score * 1.5) + $rating_score + $likes_score, 2);

        $p['rec_score'] = $final_score;

        if ($final_score > 0) {
            $recommended[] = $p;
        }

        $all_products[] = $p;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 3: SORT RECOMMENDATIONS
|--------------------------------------------------------------------------
*/
usort($recommended, function($a, $b) {
    return $b['rec_score'] <=> $a['rec_score'];
});

$recommended = array_slice($recommended, 0, 8);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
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
            background:#2563eb;
            padding:10px 16px;
            border-radius:8px;
            margin-left:10px;
        }

        .header a:hover{
            background:#1d4ed8;
        }

        .container{
            width:95%;
            max-width:1250px;
            margin:30px auto;
        }

        .section{
            margin-bottom:40px;
        }

        .section h2{
            color:#0f172a;
            margin-bottom:18px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));
            gap:20px;
        }

        .card{
            background:white;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            padding:15px;
            text-align:center;
        }

        .card img{
            width:100%;
            height:220px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:10px;
        }

        .card h3{
            margin:10px 0 8px;
            color:#0f172a;
        }

        .category{
            font-size:13px;
            color:#0f172a;
            font-weight:bold;
            margin-bottom:8px;
        }

        .desc{
            color:#475569;
            font-size:14px;
            margin-bottom:10px;
            min-height:40px;
        }

        .price{
            font-size:18px;
            font-weight:bold;
            color:#2563eb;
            margin-bottom:8px;
        }

        .stock{
            font-size:14px;
            color:#0f172a;
            margin-bottom:8px;
        }

        .meta{
            font-size:14px;
            color:#334155;
            margin-bottom:12px;
        }

        .score{
            font-size:13px;
            color:#64748b;
            margin-bottom:12px;
        }

        .btn{
            display:inline-block;
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:10px 16px;
            border-radius:8px;
            font-weight:bold;
        }

        .btn:hover{
            background:#1d4ed8;
        }

        .empty{
            background:white;
            padding:25px;
            border-radius:14px;
            color:#64748b;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>Products</strong></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="add_product.php">Add Product</a>
        <?php } ?>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <div class="section">
        <h2>🎯 Recommended For You</h2>

        <?php if (!empty($recommended)) { ?>
            <div class="grid">
                <?php foreach($recommended as $row) { ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                        <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                        <div class="price">GHS <?php echo $row['price']; ?></div>
                        <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                        <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>
                        <div class="score">Recommendation Score: <?php echo $row['rec_score']; ?></div>
                        <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">No recommendations yet.</div>
        <?php } ?>
    </div>

    <div class="section">
        <h2>🛍 All Products</h2>

        <?php if (!empty($all_products)) { ?>
            <div class="grid">
                <?php foreach($all_products as $row) { ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                        <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                        <div class="price">GHS <?php echo $row['price']; ?></div>
                        <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                        <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>
                        <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">No products available.</div>
        <?php } ?>
    </div>

</div>

</body>
</html>
<?php
$conn->close();
?>