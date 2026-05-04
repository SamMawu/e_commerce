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
| STEP 1: Current user's weighted category preferences
|--------------------------------------------------------------------------
*/
$current_pref_sql = "
    SELECT
        p.category,
        ROUND(SUM(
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
        ), 2) AS preference_score
    FROM user_interactions ui
    JOIN products p ON ui.product_id = p.id
    WHERE ui.user_id = '$user_id'
    GROUP BY p.category
    ORDER BY preference_score DESC
";

$current_pref_result = $conn->query($current_pref_sql);

$current_category_scores = [];
if ($current_pref_result && $current_pref_result->num_rows > 0) {
    while ($row = $current_pref_result->fetch_assoc()) {
        $current_category_scores[$row['category']] = (float)$row['preference_score'];
    }
}

/*
|--------------------------------------------------------------------------
| STEP 2: Get similar users by category preference overlap
|--------------------------------------------------------------------------
*/
$other_users_sql = "
    SELECT DISTINCT user_id
    FROM user_interactions
    WHERE user_id != '$user_id'
";
$other_users_result = $conn->query($other_users_sql);

$similar_users = [];

if ($other_users_result && $other_users_result->num_rows > 0) {
    while ($user_row = $other_users_result->fetch_assoc()) {
        $other_user_id = (int)$user_row['user_id'];

        $other_pref_sql = "
            SELECT
                p.category,
                ROUND(SUM(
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
                ), 2) AS preference_score
            FROM user_interactions ui
            JOIN products p ON ui.product_id = p.id
            WHERE ui.user_id = '$other_user_id'
            GROUP BY p.category
        ";

        $other_pref_result = $conn->query($other_pref_sql);

        $other_category_scores = [];
        if ($other_pref_result && $other_pref_result->num_rows > 0) {
            while ($pref_row = $other_pref_result->fetch_assoc()) {
                $other_category_scores[$pref_row['category']] = (float)$pref_row['preference_score'];
            }
        }

        $similarity_score = 0;

        foreach ($current_category_scores as $category => $my_score) {
            if (isset($other_category_scores[$category])) {
                $other_score = $other_category_scores[$category];

                if ($my_score > 0 && $other_score > 0) {
                    $similarity_score += min($my_score, $other_score);
                }
            }
        }

        if ($similarity_score > 0) {
            $similar_users[$other_user_id] = $similarity_score;
        }
    }
}

/*
|--------------------------------------------------------------------------
| STEP 3: Build collaborative product scores from similar users
|--------------------------------------------------------------------------
*/
$collaborative_product_scores = [];

foreach ($similar_users as $similar_user_id => $similarity_score) {
    $similar_products_sql = "
        SELECT
            ui.product_id,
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
            ) AS interaction_strength
        FROM user_interactions ui
        WHERE ui.user_id = '$similar_user_id'
        GROUP BY ui.product_id
        HAVING interaction_strength > 0
    ";

    $similar_products_result = $conn->query($similar_products_sql);

    if ($similar_products_result && $similar_products_result->num_rows > 0) {
        while ($product_row = $similar_products_result->fetch_assoc()) {
            $product_id = (int)$product_row['product_id'];
            $interaction_strength = (float)$product_row['interaction_strength'];

            if (!isset($collaborative_product_scores[$product_id])) {
                $collaborative_product_scores[$product_id] = 0;
            }

            $collaborative_product_scores[$product_id] += ($similarity_score * $interaction_strength);
        }
    }
}

/*
|--------------------------------------------------------------------------
| STEP 4: Load products not yet purchased by the current user
|--------------------------------------------------------------------------
*/
$products_sql = "
    SELECT
        p.*,
        COALESCE((SELECT COUNT(*) FROM product_likes pl WHERE pl.product_id = p.id), 0) AS total_likes,
        COALESCE((SELECT ROUND(AVG(pr.rating), 1) FROM product_ratings pr WHERE pr.product_id = p.id), 0) AS avg_rating,
        COALESCE((SELECT COUNT(*) FROM product_ratings pr2 WHERE pr2.product_id = p.id), 0) AS total_ratings
    FROM products p
    WHERE p.id NOT IN (
        SELECT oi.product_id
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = '$user_id'
    )
    ORDER BY p.id DESC
";

$products_result = $conn->query($products_sql);

$recommended_products = [];

if ($products_result && $products_result->num_rows > 0) {
    while ($product = $products_result->fetch_assoc()) {
        $product_id = (int)$product['id'];
        $category = $product['category'];

        /*
        |--------------------------------------------------------------------------
        | Content score
        |--------------------------------------------------------------------------
        */
        $category_score = isset($current_category_scores[$category]) ? $current_category_scores[$category] : 0;

        /*
        |--------------------------------------------------------------------------
        | Collaborative score
        |--------------------------------------------------------------------------
        */
        $collab_score = isset($collaborative_product_scores[$product_id]) ? $collaborative_product_scores[$product_id] : 0;

        /*
        |--------------------------------------------------------------------------
        | Product popularity score
        |--------------------------------------------------------------------------
        */
        $rating_score = (float)$product['avg_rating'];
        $likes_score = min((int)$product['total_likes'], 10) * 0.2;

        /*
        |--------------------------------------------------------------------------
        | Final hybrid score
        |--------------------------------------------------------------------------
        | AHCF Hybrid Formula
        | final_score =
        |   (content_score * 1.5)
        | + (collaborative_score * 0.4)
        | + rating_score
        | + likes_score
        |--------------------------------------------------------------------------
        */
        $final_score = round(
            ($category_score * 1.5) +
            ($collab_score * 0.4) +
            $rating_score +
            $likes_score,
            2
        );

        $product['content_score'] = $category_score;
        $product['collaborative_score'] = round($collab_score, 2);
        $product['recommendation_score'] = $final_score;

        $recommended_products[] = $product;
    }
}

/*
|--------------------------------------------------------------------------
| STEP 5: Sort recommendations by final score
|--------------------------------------------------------------------------
*/
usort($recommended_products, function ($a, $b) {
    return $b['recommendation_score'] <=> $a['recommendation_score'];
});

/*
|--------------------------------------------------------------------------
| STEP 6: Limit top recommendations
|--------------------------------------------------------------------------
*/
$recommended_products = array_slice($recommended_products, 0, 12);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recommended Products</title>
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
            max-width:1250px;
            margin:30px auto;
        }

        .intro-box{
            background:white;
            padding:22px;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            margin-bottom:25px;
        }

        .intro-box h2{
            color:#0f172a;
            margin-bottom:12px;
        }

        .intro-box p{
            color:#475569;
            line-height:1.7;
            margin-bottom:10px;
        }

        .score-list{
            margin-top:10px;
            padding-left:20px;
            color:#334155;
        }

        .score-list li{
            margin-bottom:6px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));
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
        }

        .card h3{
            margin:12px 0 8px;
            color:#0f172a;
        }

        .category{
            font-size:13px;
            color:#0f172a;
            font-weight:bold;
            margin-bottom:8px;
        }

        .card p{
            color:#475569;
            font-size:14px;
            margin-bottom:10px;
        }

        .price{
            font-size:18px;
            font-weight:bold;
            color:#2563eb;
            margin-bottom:10px;
        }

        .meta{
            font-size:13px;
            color:#334155;
            margin-bottom:12px;
            line-height:1.7;
        }

        .rec-score{
            font-size:14px;
            font-weight:bold;
            color:#0f172a;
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
            padding:30px;
            border-radius:14px;
            text-align:center;
            color:#64748b;
            font-size:18px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>Recommended Products</strong></div>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="view_products.php">All Products</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="intro-box">
        <h2>Adaptive Hybrid Collaborative Filtering Recommendations</h2>
        <p>
            These recommendations combine:
            your weighted category preferences,
            product popularity,
            and the behavior of similar users.
        </p>

        <?php if (!empty($current_category_scores)) { ?>
            <p><strong>Your current category preference scores:</strong></p>
            <ul class="score-list">
                <?php foreach ($current_category_scores as $category => $score) { ?>
                    <li>
                        <?php echo htmlspecialchars($category); ?>:
                        <strong><?php echo $score; ?></strong>
                    </li>
                <?php } ?>
            </ul>
        <?php } else { ?>
            <p>
                You do not have enough interaction history yet, so recommendations may still be general.
            </p>
        <?php } ?>

        <p>
            <strong>Similar users found:</strong> <?php echo count($similar_users); ?>
        </p>
    </div>

    <?php if (!empty($recommended_products)) { ?>
        <div class="grid">
            <?php foreach ($recommended_products as $row) { ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <div class="price">GHS <?php echo $row['price']; ?></div>
                    <div class="meta">
                        Likes: <?php echo $row['total_likes']; ?><br>
                        Rating: <?php echo $row['avg_rating'] ? $row['avg_rating'] : '0'; ?> / 5<br>
                        Ratings Count: <?php echo $row['total_ratings']; ?><br>
                        Content Score: <?php echo $row['content_score']; ?><br>
                        Collaborative Score: <?php echo $row['collaborative_score']; ?>
                    </div>
                    <div class="rec-score">Final Recommendation Score: <?php echo $row['recommendation_score']; ?></div>
                    <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="empty">
            No recommendations available yet.
        </div>
    <?php } ?>
</div>

</body>
</html>
<?php
$conn->close();
?>