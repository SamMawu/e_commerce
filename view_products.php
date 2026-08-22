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

$interaction_check_sql = "SELECT COUNT(*) AS total_interactions FROM user_interactions WHERE user_id = '$user_id'";
$interaction_check_result = $conn->query($interaction_check_sql);
$total_interactions = 0;

if ($interaction_check_result && $interaction_check_result->num_rows > 0) {
    $total_interactions = (int)$interaction_check_result->fetch_assoc()['total_interactions'];
}

$is_new_user = ($total_interactions == 0);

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

$best_rated_sql .= " ORDER BY rating DESC, likes DESC, p.id DESC LIMIT 8";
$best_rated_result = $conn->query($best_rated_sql);

$popular_categories_sql = "
    SELECT
        p.category,
        COUNT(ui.id) AS total_activity
    FROM products p
    LEFT JOIN user_interactions ui ON p.id = ui.product_id
    WHERE p.status = 'available'
    GROUP BY p.category
    ORDER BY total_activity DESC, p.category ASC
    LIMIT 8
";

$popular_categories_result = $conn->query($popular_categories_sql);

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

$recent_sql .= " ORDER BY p.id DESC LIMIT 8";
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
            background:#f6f6f4;
            color:#111;
        }

        .top-bar{
            background:#003c3c;
            color:white;
            padding:10px 35px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            font-size:14px;
            letter-spacing:1px;
        }

        .top-bar a{
            color:white;
            text-decoration:none;
            margin-left:18px;
        }

        .main-header{
            background:white;
            padding:25px 40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            border-bottom:1px solid #e5e5e5;
        }

        .logo{
            font-size:28px;
            letter-spacing:9px;
            font-weight:bold;
            color:#111;
            min-width:250px;
        }

        .logo span{
            display:block;
            font-size:12px;
            letter-spacing:5px;
            text-align:center;
            margin-top:5px;
            font-weight:normal;
        }

        .search-box{
            width:42%;
            height:55px;
            border:1px solid #888;
            display:flex;
            align-items:center;
            padding:0 16px;
            background:white;
        }

        .search-box input{
            border:none;
            outline:none;
            width:100%;
            padding:12px;
            font-size:16px;
        }

        .header-icons a{
            text-decoration:none;
            color:#111;
            margin-left:20px;
            font-size:16px;
        }

        .nav{
            background:white;
            padding:15px 35px;
            display:flex;
            gap:28px;
            overflow-x:auto;
            border-bottom:1px solid #ddd;
        }

        .nav a{
            text-decoration:none;
            color:#111;
            font-size:16px;
            white-space:nowrap;
        }

        .nav a:hover{
            color:#c00000;
        }

        .sale{
            color:red !important;
        }

        .promo{
            background:#000;
            color:white;
            text-align:center;
            padding:10px;
            font-weight:bold;
        }

        .container{
            width:95%;
            max-width:1300px;
            margin:30px auto;
        }

        .message{
            background:#e5f8ed;
            color:#166534;
            padding:14px 18px;
            border-radius:4px;
            margin-bottom:20px;
            font-weight:bold;
        }

        .cold-start-box{
            background:white;
            border-left:5px solid #003c3c;
            padding:18px 22px;
            margin-bottom:25px;
            box-shadow:0 3px 14px rgba(0,0,0,0.08);
            line-height:1.6;
        }

        .filter-box{
            background:white;
            padding:20px;
            margin-bottom:35px;
            border:1px solid #ddd;
            box-shadow:0 3px 14px rgba(0,0,0,0.06);
        }

        .filter-box form{
            display:flex;
            align-items:center;
            gap:14px;
            flex-wrap:wrap;
        }

        .filter-box label{
            font-weight:bold;
        }

        .filter-box select{
            padding:12px 15px;
            border:1px solid #999;
            min-width:240px;
            font-size:15px;
            background:white;
        }

        .filter-box button{
            background:#003c3c;
            color:white;
            border:none;
            padding:13px 22px;
            cursor:pointer;
            font-weight:bold;
        }

        .filter-box button:hover{
            background:#005858;
        }

        .reset-link{
            color:#003c3c;
            text-decoration:underline;
            font-weight:bold;
        }

        .section{
            margin-bottom:55px;
        }

        .section-title{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:22px;
            border-bottom:1px solid #d8d8d8;
            padding-bottom:12px;
        }

        .section-title h2{
            font-size:28px;
            color:#111;
            font-weight:500;
        }

        .section-title p{
            color:#555;
            font-size:15px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));
            gap:24px;
        }

        .category-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(190px, 1fr));
            gap:18px;
        }

        .category-card{
            background:white;
            border:1px solid #ddd;
            padding:24px;
            text-align:center;
            box-shadow:0 4px 14px rgba(0,0,0,0.06);
        }

        .category-card h3{
            font-size:20px;
            margin-bottom:10px;
        }

        .category-card p{
            color:#666;
            margin-bottom:18px;
        }

        .category-card a{
            background:#003c3c;
            color:white;
            padding:11px 18px;
            text-decoration:none;
            display:inline-block;
            font-weight:bold;
        }

        .card{
            background:white;
            border:1px solid #ddd;
            box-shadow:0 4px 14px rgba(0,0,0,0.07);
            transition:0.25s;
            position:relative;
        }

        .card:hover{
            transform:translateY(-4px);
            box-shadow:0 8px 24px rgba(0,0,0,0.12);
        }

        .product-image{
            width:100%;
            height:250px;
            background:#f1f1f1;
            overflow:hidden;
        }

        .product-image img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
            transition:0.3s;
        }

        .card:hover .product-image img{
            transform:scale(1.04);
        }

        .product-info{
            padding:17px;
        }

        .card h3{
            font-size:18px;
            margin-bottom:8px;
            color:#111;
            min-height:44px;
        }

        .category{
            font-size:13px;
            color:#003c3c;
            font-weight:bold;
            margin-bottom:10px;
        }

        .desc{
            color:#555;
            font-size:14px;
            line-height:1.5;
            margin-bottom:12px;
            min-height:42px;
        }

        .price{
            font-size:20px;
            font-weight:bold;
            color:#111;
            margin-bottom:8px;
        }

        .stock{
            font-size:14px;
            color:#555;
            margin-bottom:10px;
        }

        .meta{
            font-size:14px;
            color:#333;
            margin-bottom:13px;
        }

        .score{
            font-size:13px;
            color:#666;
            line-height:1.6;
            margin-bottom:14px;
            background:#f7f7f7;
            padding:10px;
        }

        .btn{
            display:inline-block;
            background:#003c3c;
            color:white;
            padding:11px 16px;
            text-decoration:none;
            font-weight:bold;
            margin:4px 4px 0 0;
            border:none;
        }

        .btn:hover{
            background:#005858;
        }

        .delete-btn{
            background:#c00000;
        }

        .delete-btn:hover{
            background:#8f0000;
        }

        .empty{
            background:white;
            padding:25px;
            color:#555;
            border:1px solid #ddd;
        }

        @media(max-width:900px){
            .top-bar{
                flex-direction:column;
                gap:8px;
                text-align:center;
            }

            .main-header{
                flex-direction:column;
                gap:20px;
            }

            .logo{
                min-width:auto;
                text-align:center;
            }

            .search-box{
                width:100%;
            }

            .header-icons{
                display:flex;
                flex-wrap:wrap;
                justify-content:center;
            }

            .nav{
                padding:14px 18px;
            }

            .section-title{
                flex-direction:column;
                align-items:flex-start;
                gap:8px;
            }
        }
    </style>
</head>

<body>

<div class="top-bar">
    <div>NEVER MISS SMART PRODUCT DEALS</div>
    <div>
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="add_product.php">Add Product</a>
            <a href="admin_orders.php">Manage Orders</a>
        <?php } else { ?>
            <a href="my_orders.php">My Orders</a>
        <?php } ?>

        <a href="dashboard.php">My Account</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="main-header">
    <div class="logo">
        ECOMMERCE
        <span>SMART SHOPPING</span>
    </div>

    <div class="search-box">
        🔍
        <input type="text" placeholder="Search product or brand">
    </div>

    <div class="header-icons">
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="add_product.php">Add Product</a>
            <a href="admin_orders.php">Orders</a>
        <?php } else { ?>
            <a href="my_orders.php">🛒</a>
        <?php } ?>

        <a href="dashboard.php">Account</a>
    </div>
</div>

<div class="nav">
    <a href="view_products.php">All Products</a>
    <?php
    $nav_cat_sql = "SELECT DISTINCT category FROM products WHERE status = 'available' ORDER BY category ASC LIMIT 8";
    $nav_cat_result = $conn->query($nav_cat_sql);

    if ($nav_cat_result && $nav_cat_result->num_rows > 0) {
        while ($nav = $nav_cat_result->fetch_assoc()) {
            echo "<a href='view_products.php?category=" . urlencode($nav['category']) . "'>" . htmlspecialchars($nav['category']) . "</a>";
        }
    }
    ?>
    <a href="#" class="sale">Sale & Offers</a>
</div>

<div class="promo">
    Personalized product recommendations powered by Adaptive Hybrid Collaborative Filtering
</div>

<div class="container">

    <?php if (isset($_GET['message']) && $_GET['message'] == 'product_removed') { ?>
        <div class="message">Product removed successfully.</div>
    <?php } ?>

    <?php if ($is_new_user) { ?>
        <div class="cold-start-box">
            <strong>Welcome!</strong> Since you are new, we are showing best rated products, popular categories, and recently added products. Your recommendations will become personalized as you view, like, rate, and buy products.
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
            <div class="section-title">
                <h2>⭐ Best Rated Products</h2>
                <p>Recommended for first-time users</p>
            </div>

            <?php if ($best_rated_result && $best_rated_result->num_rows > 0) { ?>
                <div class="grid">
                    <?php while($row = $best_rated_result->fetch_assoc()) { ?>
                        <div class="card">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                            </div>

                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                                <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                                <div class="price">GHS <?php echo $row['price']; ?></div>
                                <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                                <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>
                                <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No best-rated products available yet.</div>
            <?php } ?>
        </div>

        <div class="section">
            <div class="section-title">
                <h2>🔥 Popular Categories</h2>
                <p>Explore categories other users interact with</p>
            </div>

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
            <div class="section-title">
                <h2>🆕 Recently Added Products</h2>
                <p>Newest products added by admin</p>
            </div>

            <?php if ($recent_result && $recent_result->num_rows > 0) { ?>
                <div class="grid">
                    <?php while($row = $recent_result->fetch_assoc()) { ?>
                        <div class="card">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                            </div>

                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                                <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                                <div class="price">GHS <?php echo $row['price']; ?></div>
                                <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                                <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>
                                <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No recently added products available.</div>
            <?php } ?>
        </div>

    <?php } else { ?>

        <div class="section">
            <div class="section-title">
                <h2>🎯 Recommended For You</h2>
                <p>Based on your behavior and similar users</p>
            </div>

            <?php if (!empty($recommended)) { ?>
                <div class="grid">
                    <?php foreach($recommended as $row) { ?>
                        <div class="card">
                            <div class="product-image">
                                <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                            </div>

                            <div class="product-info">
                                <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                                <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                                <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                                <div class="price">GHS <?php echo $row['price']; ?></div>
                                <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                                <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>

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
                        </div>
                    <?php } ?>
                </div>
            <?php } else { ?>
                <div class="empty">No recommendations yet. Interact with products first.</div>
            <?php } ?>
        </div>

    <?php } ?>

    <div class="section">
        <div class="section-title">
            <h2>🛍 All Products</h2>
            <p>Browse all available products</p>
        </div>

        <?php if (!empty($all_products)) { ?>
            <div class="grid">
                <?php foreach($all_products as $row) { ?>
                    <div class="card">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                        </div>

                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <div class="category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                            <div class="desc"><?php echo htmlspecialchars($row['description']); ?></div>
                            <div class="price">GHS <?php echo $row['price']; ?></div>
                            <div class="stock">Stock: <?php echo $row['stock']; ?></div>
                            <div class="meta">⭐ <?php echo $row['rating'] ? $row['rating'] : '0'; ?> | 👍 <?php echo $row['likes']; ?></div>

                            <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>

                            <?php if ($_SESSION['role'] == 'admin') { ?>
                                <a class="btn delete-btn"
                                   href="delete_product.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Are you sure you want to remove this product?');">
                                   Remove
                                </a>
                            <?php } ?>
                        </div>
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