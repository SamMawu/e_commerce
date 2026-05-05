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
$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';

$cat_sql = "SELECT DISTINCT category FROM products WHERE status = 'available' ORDER BY category ASC";
$cat_result = $conn->query($cat_sql);

/*
|--------------------------------------------------------------------------
| CHECK IF USER IS NEW / COLD START
|--------------------------------------------------------------------------
*/
$interaction_check_sql = "SELECT COUNT(*) AS total_interactions FROM user_interactions WHERE user_id = '$user_id'";
$interaction_check_result = $conn->query($interaction_check_sql);
$total_interactions = 0;

if ($interaction_check_result && $interaction_check_result->num_rows > 0) {
    $total_interactions = (int)$interaction_check_result->fetch_assoc()['total_interactions'];
}

$is_new_user = ($total_interactions == 0);

/*
|--------------------------------------------------------------------------
| CURRENT USER CATEGORY PREFERENCE
|--------------------------------------------------------------------------
*/
$user_pref_sql = "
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
    AND p.status = 'available'
    GROUP BY p.category
";

$user_pref_result = $conn->query($user_pref_sql);

$user_category_scores = [];

if ($user_pref_result && $user_pref_result->num_rows > 0) {
    while ($row = $user_pref_result->fetch_assoc()) {
        $user_category_scores[$row['category']] = (float)$row['score'];
    }
}

/*
|--------------------------------------------------------------------------
| FIND SIMILAR USERS
|--------------------------------------------------------------------------
*/
$similar_users = [];

if (!empty($user_category_scores)) {
    foreach ($user_category_scores as $category => $score) {
        if ($score <= 0) {
            continue;
        }

        $safe_category = $conn->real_escape_string($category);

        $similar_sql = "
            SELECT
                ui.user_id,
                SUM(
                    CASE ui.interaction_type
                        WHEN 'purchase' THEN 5
                        WHEN 'rate' THEN 4
                        WHEN 'like' THEN 3
                        WHEN 'view' THEN 1
                        ELSE 0
                    END
                ) AS similarity_score
            FROM user_interactions ui
            JOIN products p ON ui.product_id = p.id
            WHERE ui.user_id != '$user_id'
            AND p.category = '$safe_category'
            AND p.status = 'available'
            AND ui.interaction_type IN ('purchase','rate','like','view')
            GROUP BY ui.user_id
            HAVING similarity_score > 0
        ";

        $similar_result = $conn->query($similar_sql);

        if ($similar_result && $similar_result->num_rows > 0) {
            while ($sim = $similar_result->fetch_assoc()) {
                $sim_user_id = (int)$sim['user_id'];
                $sim_score = (float)$sim['similarity_score'];

                if (!isset($similar_users[$sim_user_id])) {
                    $similar_users[$sim_user_id] = 0;
                }

                $similar_users[$sim_user_id] += $sim_score;
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| RECENT CATEGORY SHIFTS FROM SIMILAR USERS
|--------------------------------------------------------------------------
*/
$similar_category_scores = [];

if (!empty($similar_users)) {
    foreach ($similar_users as $sim_user_id => $similarity_score) {
        $recent_sql = "
            SELECT
                p.category,
                SUM(
                    (
                        CASE ui.interaction_type
                            WHEN 'purchase' THEN 5
                            WHEN 'rate' THEN 4
                            WHEN 'like' THEN 3
                            WHEN 'view' THEN 1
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
                ) AS recent_score
            FROM user_interactions ui
            JOIN products p ON ui.product_id = p.id
            WHERE ui.user_id = '$sim_user_id'
            AND p.status = 'available'
            AND ui.interaction_type IN ('purchase','rate','like','view')
            GROUP BY p.category
            HAVING recent_score > 0
        ";

        $recent_result = $conn->query($recent_sql);

        if ($recent_result && $recent_result->num_rows > 0) {
            while ($recent = $recent_result->fetch_assoc()) {
                $category = $recent['category'];
                $recent_score = (float)$recent['recent_score'];

                if (!isset($similar_category_scores[$category])) {
                    $similar_category_scores[$category] = 0;
                }

                $similar_category_scores[$category] += ($recent_score * $similarity_score * 0.2);
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| LOAD AVAILABLE PRODUCTS
|--------------------------------------------------------------------------
*/
$sql = "
    SELECT
        p.*,
        COALESCE((SELECT COUNT(*) FROM product_likes WHERE product_id = p.id), 0) AS likes,
        COALESCE((SELECT ROUND(AVG(rating),1) FROM product_ratings WHERE product_id = p.id), 0) AS rating
    FROM products p
    WHERE p.status = 'available'
";

if (!empty($selected_category)) {
    $safe_category = $conn->real_escape_string($selected_category);
    $sql .= " AND p.category = '$safe_category'";
}

$sql .= " ORDER BY p.id DESC";

$result = $conn->query($sql);

$recommended = [];
$all_products = [];

if ($result && $result->num_rows > 0) {
    while ($p = $result->fetch_assoc()) {
        $category = $p['category'];

        $own_score = $user_category_scores[$category] ?? 0;
        $similar_user_score = $similar_category_scores[$category] ?? 0;

        $rating_score = (float)$p['rating'];
        $likes_score = min((int)$p['likes'], 10) * 0.2;

        $final_score = round(
            ($own_score * 1.5) +
            ($similar_user_score * 1.2) +
            $rating_score +
            $likes_score,
            2
        );

        $p['own_score'] = round($own_score, 2);
        $p['similar_user_score'] = round($similar_user_score, 2);
        $p['rec_score'] = $final_score;

        if ($final_score > 0) {
            $recommended[] = $p;
        }

        $all_products[] = $p;
    }
}

usort($recommended, function($a, $b) {
    return $b['rec_score'] <=> $a['rec_score'];
});

$recommended = array_slice($recommended, 0, 8);

/*
|--------------------------------------------------------------------------
| COLD START: BEST RATED PRODUCTS
|--------------------------------------------------------------------------
*/
$best_rated_sql = "
    SELECT
        p.*,
        COALESCE((SELECT COUNT(*) FROM product_likes WHERE product_id = p.id), 0) AS likes,
        COALESCE((SELECT ROUND(AVG(rating),1) FROM product_ratings WHERE product_id = p.id), 0) AS rating
    FROM products p
    WHERE p.status = 'available'
";

if (!empty($selected_category)) {
    $safe_category = $conn->real_escape_string($selected_category);
    $best_rated_sql .= " AND p.category = '$safe_category'";
}

$best_rated_sql .= "
    ORDER BY rating DESC, likes DESC, p.id DESC
    LIMIT 8
";

$best_rated_result = $conn->query($best_rated_sql);

/*
|--------------------------------------------------------------------------
| COLD START: POPULAR CATEGORIES
|--------------------------------------------------------------------------
*/
$popular_categories_sql = "
    SELECT
        p.category,
        COUNT(ui.id) AS total_activity
    FROM products p
    LEFT JOIN user_interactions ui ON p.id = ui.product_id
    WHERE p.status = 'available'
    GROUP BY p.category
    ORDER BY total_activity DESC, p.category ASC
    LIMIT 6
";

$popular_categories_result = $conn->query($popular_categories_sql);

/*
|--------------------------------------------------------------------------
| COLD START: RECENTLY ADDED PRODUCTS
|--------------------------------------------------------------------------
*/
$recent_sql = "
    SELECT
        p.*,
        COALESCE((SELECT COUNT(*) FROM product_likes WHERE product_id = p.id), 0) AS likes,
        COALESCE((SELECT ROUND(AVG(rating),1) FROM product_ratings WHERE product_id = p.id), 0) AS rating
    FROM products p
    WHERE p.status = 'available'
";

if (!empty($selected_category)) {
    $safe_category = $conn->real_escape_string($selected_category);
    $recent_sql .= " AND p.category = '$safe_category'";
}

$recent_sql .= "
    ORDER BY p.id DESC
    LIMIT 8
";

$recent_result = $conn->query($recent_sql);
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

        .message{
            background:#dcfce7;
            color:#166534;
            padding:14px 18px;
            border-radius:10px;
            margin-bottom:20px;
            font-weight:bold;
        }

        .cold-start-box{
            background:#fff7ed;
            color:#9a3412;
            padding:16px 18px;
            border-radius:12px;
            margin-bottom:25px;
            border:1px solid #fed7aa;
            font-weight:bold;
        }

        .filter-box{
            background:white;
            padding:18px;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            margin-bottom:30px;
        }

        .filter-box form{
            display:flex;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .filter-box label{
            font-weight:bold;
            color:#0f172a;
        }

        .filter-box select{
            padding:10px 14px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            min-width:220px;
            font-size:15px;
        }

        .filter-box button{
            background:#2563eb;
            color:white;
            border:none;
            padding:11px 18px;
            border-radius:8px;
            cursor:pointer;
            font-weight:bold;
        }

        .filter-box button:hover{
            background:#1d4ed8;
        }

        .reset-link{
            text-decoration:none;
            color:#2563eb;
            font-weight:bold;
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

        .category-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(180px, 1fr));
            gap:15px;
        }

        .category-card{
            background:white;
            border-radius:14px;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            padding:20px;
            text-align:center;
        }

        .category-card h3{
            color:#0f172a;
            margin-bottom:10px;
        }

        .category-card p{
            color:#64748b;
            margin-bottom:15px;
        }

        .category-card a{
            display:inline-block;
            background:#2563eb;
            color:white;
            text-decoration:none;
            padding:10px 14px;
            border-radius:8px;
            font-weight:bold;
        }

        .category-card a:hover{
            background:#1d4ed8;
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
            line-height:1.6;
        }

        .btn{
            display:inline-block;
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:10px 16px;
            border-radius:8px;
            font-weight:bold;
            margin:4px;
        }

        .btn:hover{
            background:#1d4ed8;
        }

        .delete-btn{
            background:#dc2626;
        }

        .delete-btn:hover{
            background:#b91c1c;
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

    <?php if (isset($_GET['message']) && $_GET['message'] == 'product_removed') { ?>
        <div class="message">Product removed successfully.</div>
    <?php } ?>

    <?php if ($is_new_user) { ?>
        <div class="cold-start-box">
            Welcome! Since you are new, we are showing best rated products, popular categories, and recently added products. Your recommendations will become personalized as you view, like, rate, and buy products.
        </div>
    <?php } ?>

    <div class="filter-box">
        <form method="GET" action="view_products.php">
            <label for="category">Filter by Category:</label>

            <select name="category" id="category">
                <option value="">All Categories</option>

                <?php
                if ($cat_result && $cat_result->num_rows > 0) {
                    while ($cat = $cat_result->fetch_assoc()) {
                        $category_name = $cat['category'];
                        $selected = ($selected_category == $category_name) ? 'selected' : '';
                        echo "<option value='" . htmlspecialchars($category_name) . "' $selected>" . htmlspecialchars($category_name) . "</option>";
                    }
                }
                ?>
            </select>

            <button type="submit">Apply</button>
            <a class="reset-link" href="view_products.php">Reset</a>
        </form>
    </div>

    <?php if ($is_new_user) { ?>

        <div class="section">
            <h2>⭐ Best Rated Products</h2>

            <?php if ($best_rated_result && $best_rated_result->num_rows > 0) { ?>
                <div class="grid">
                    <?php while($row = $best_rated_result->fetch_assoc()) { ?>
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">

                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                            <div class="category">
                                Category: <?php echo htmlspecialchars($row['category']); ?>
                            </div>

                            <div class="desc">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </div>

                            <div class="price">
                                GHS <?php echo $row['price']; ?>
                            </div>

                            <div class="stock">
                                Stock: <?php echo $row['stock']; ?>
                            </div>

                            <div class="meta">
                                ⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> |
                                👍 <?php echo $row['likes']; ?>
                            </div>

                            <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No best-rated products available yet.</div>
            <?php } ?>
        </div>

        <div class="section">
            <h2>🔥 Popular Categories</h2>

            <?php if ($popular_categories_result && $popular_categories_result->num_rows > 0) { ?>
                <div class="category-grid">
                    <?php while($cat = $popular_categories_result->fetch_assoc()) { ?>
                        <div class="category-card">
                            <h3><?php echo htmlspecialchars($cat['category']); ?></h3>
                            <p>Total Activity: <?php echo $cat['total_activity']; ?></p>
                            <a href="view_products.php?category=<?php echo urlencode($cat['category']); ?>">View Category</a>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No popular categories available yet.</div>
            <?php } ?>
        </div>

        <div class="section">
            <h2>🆕 Recently Added Products</h2>

            <?php if ($recent_result && $recent_result->num_rows > 0) { ?>
                <div class="grid">
                    <?php while($row = $recent_result->fetch_assoc()) { ?>
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">

                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                            <div class="category">
                                Category: <?php echo htmlspecialchars($row['category']); ?>
                            </div>

                            <div class="desc">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </div>

                            <div class="price">
                                GHS <?php echo $row['price']; ?>
                            </div>

                            <div class="stock">
                                Stock: <?php echo $row['stock']; ?>
                            </div>

                            <div class="meta">
                                ⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> |
                                👍 <?php echo $row['likes']; ?>
                            </div>

                            <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No recently added products available.</div>
            <?php } ?>
        </div>

    <?php } else { ?>

        <div class="section">
            <h2>🎯 Recommended For You</h2>

            <?php if (!empty($recommended)) { ?>
                <div class="grid">
                    <?php foreach($recommended as $row) { ?>
                        <div class="card">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">

                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                            <div class="category">
                                Category: <?php echo htmlspecialchars($row['category']); ?>
                            </div>

                            <div class="desc">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </div>

                            <div class="price">
                                GHS <?php echo $row['price']; ?>
                            </div>

                            <div class="stock">
                                Stock: <?php echo $row['stock']; ?>
                            </div>

                            <div class="meta">
                                ⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> |
                                👍 <?php echo $row['likes']; ?>
                            </div>

                            <div class="score">
                                Own Interest Score: <?php echo $row['own_score']; ?><br>
                                Similar Users Score: <?php echo $row['similar_user_score']; ?><br>
                                Final Recommendation Score: <?php echo $row['rec_score']; ?>
                            </div>

                            <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>

                            <?php if ($_SESSION['role'] == 'admin') { ?>
                                <a class="btn delete-btn"
                                   href="delete_product.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Are you sure you want to remove this product?');">
                                   Remove
                                </a>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No recommendations yet. Interact with products first.</div>
            <?php } ?>
        </div>

    <?php } ?>

    <div class="section">
        <h2>🛍 All Products</h2>

        <?php if (!empty($all_products)) { ?>
            <div class="grid">
                <?php foreach($all_products as $row) { ?>
                    <div class="card">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">

                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>

                        <div class="category">
                            Category: <?php echo htmlspecialchars($row['category']); ?>
                        </div>

                        <div class="desc">
                            <?php echo htmlspecialchars($row['description']); ?>
                        </div>

                        <div class="price">
                            GHS <?php echo $row['price']; ?>
                        </div>

                        <div class="stock">
                            Stock: <?php echo $row['stock']; ?>
                        </div>

                        <div class="meta">
                            ⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> |
                            👍 <?php echo $row['likes']; ?>
                        </div>

                        <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>

                        <?php if ($_SESSION['role'] == 'admin') { ?>
                            <a class="btn delete-btn"
                               href="delete_product.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure you want to remove this product?');">
                               Remove
                            </a>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">No products available in this category.</div>
        <?php } ?>
    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>