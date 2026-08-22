<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Product not found.";
    exit();
}

$user_id = (int) $_SESSION['user_id'];
$product_id = (int) $_GET['id'];

$insert_view = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'view')";
$conn->query($insert_view);

$sql = "SELECT * FROM products WHERE id = '$product_id' AND status = 'available'";
$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}

if ($result->num_rows == 0) {
    echo "Product not found or removed.";
    exit();
}

$product = $result->fetch_assoc();

$likes_sql = "SELECT COUNT(*) AS total_likes FROM product_likes WHERE product_id = '$product_id'";
$likes_result = $conn->query($likes_sql);
$total_likes = 0;

if ($likes_result && $likes_result->num_rows > 0) {
    $total_likes = (int)$likes_result->fetch_assoc()['total_likes'];
}

$rating_sql = "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total_ratings
               FROM product_ratings
               WHERE product_id = '$product_id'";
$rating_result = $conn->query($rating_sql);
$avg_rating = 0;
$total_ratings = 0;

if ($rating_result && $rating_result->num_rows > 0) {
    $rating_data = $rating_result->fetch_assoc();
    $avg_rating = $rating_data['avg_rating'] ? round($rating_data['avg_rating'], 1) : 0;
    $total_ratings = (int)$rating_data['total_ratings'];
}

$user_rating_sql = "SELECT rating FROM product_ratings
                    WHERE user_id = '$user_id' AND product_id = '$product_id'";
$user_rating_result = $conn->query($user_rating_sql);
$user_rating = 0;

if ($user_rating_result && $user_rating_result->num_rows > 0) {
    $user_rating = (int)$user_rating_result->fetch_assoc()['rating'];
}

$user_like_sql = "SELECT id FROM product_likes
                  WHERE user_id = '$user_id' AND product_id = '$product_id'";
$user_like_result = $conn->query($user_like_sql);
$user_liked = ($user_like_result && $user_like_result->num_rows > 0);

$related_sql = "
    SELECT
        p.*,
        COUNT(*) AS overlap_score,
        COALESCE((SELECT COUNT(*) FROM product_likes pl WHERE pl.product_id = p.id), 0) AS likes,
        COALESCE((SELECT ROUND(AVG(pr.rating),1) FROM product_ratings pr WHERE pr.product_id = p.id), 0) AS rating
    FROM user_interactions ui2
    JOIN products p ON ui2.product_id = p.id
    WHERE ui2.user_id IN (
        SELECT DISTINCT ui.user_id
        FROM user_interactions ui
        WHERE ui.product_id = '$product_id'
        AND ui.interaction_type IN ('like', 'purchase', 'rate')
    )
    AND ui2.product_id != '$product_id'
    AND ui2.interaction_type IN ('like', 'purchase', 'rate')
    AND p.status = 'available'
    GROUP BY p.id
    ORDER BY overlap_score DESC, rating DESC, likes DESC
    LIMIT 6
";

$related_result = $conn->query($related_sql);
$related_products = [];

if ($related_result && $related_result->num_rows > 0) {
    while ($row = $related_result->fetch_assoc()) {
        $related_products[] = $row;
    }
}

if (empty($related_products)) {
    $safe_category = $conn->real_escape_string($product['category']);

    $fallback_sql = "
        SELECT
            p.*,
            COALESCE((SELECT COUNT(*) FROM product_likes pl WHERE pl.product_id = p.id), 0) AS likes,
            COALESCE((SELECT ROUND(AVG(pr.rating),1) FROM product_ratings pr WHERE pr.product_id = p.id), 0) AS rating
        FROM products p
        WHERE p.category = '$safe_category'
        AND p.id != '$product_id'
        AND p.status = 'available'
        ORDER BY rating DESC, likes DESC, id DESC
        LIMIT 6
    ";

    $fallback_result = $conn->query($fallback_sql);

    if ($fallback_result && $fallback_result->num_rows > 0) {
        while ($row = $fallback_result->fetch_assoc()) {
            $related_products[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>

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

        .page-container{
            width:95%;
            max-width:1300px;
            margin:35px auto;
        }

        .breadcrumb{
            margin-bottom:20px;
            color:#555;
            font-size:14px;
        }

        .breadcrumb a{
            color:#003c3c;
            text-decoration:none;
            font-weight:bold;
        }

        .product-wrapper{
            background:white;
            border:1px solid #ddd;
            box-shadow:0 4px 18px rgba(0,0,0,0.08);
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:35px;
            padding:35px;
            margin-bottom:40px;
        }

        .product-image-box{
            background:#f2f2f2;
            border:1px solid #ddd;
            height:520px;
            overflow:hidden;
        }

        .product-image-box img{
            width:100%;
            height:100%;
            object-fit:cover;
            display:block;
        }

        .product-info h1{
            font-size:36px;
            font-weight:500;
            margin-bottom:12px;
            color:#111;
        }

        .category{
            display:inline-block;
            color:#003c3c;
            font-weight:bold;
            margin-bottom:15px;
            font-size:15px;
        }

        .description{
            color:#555;
            line-height:1.7;
            font-size:16px;
            margin-bottom:18px;
        }

        .price{
            font-size:32px;
            font-weight:bold;
            color:#111;
            margin-bottom:12px;
        }

        .stock{
            color:#555;
            font-size:16px;
            margin-bottom:20px;
        }

        .stats-box{
            background:#f8f8f8;
            border:1px solid #ddd;
            padding:18px;
            margin-bottom:22px;
        }

        .stats-box p{
            margin-bottom:8px;
            color:#333;
            font-size:15px;
        }

        .notice-success{
            background:#e5f8ed;
            color:#166534;
            padding:14px 18px;
            border-left:5px solid #166534;
            margin-bottom:18px;
            font-weight:bold;
        }

        .notice-warning{
            background:#fff7ed;
            color:#9a3412;
            padding:14px 18px;
            border-left:5px solid #f97316;
            margin-bottom:18px;
            font-weight:bold;
        }

        .action-box{
            border:1px solid #ddd;
            padding:20px;
            margin-bottom:18px;
            background:white;
        }

        .action-box h3{
            font-size:20px;
            margin-bottom:15px;
            font-weight:500;
        }

        label{
            display:block;
            font-weight:bold;
            margin-bottom:8px;
        }

        input, select{
            padding:13px;
            border:1px solid #999;
            font-size:15px;
            margin-bottom:15px;
            outline:none;
            background:white;
        }

        input:focus, select:focus{
            border-color:#003c3c;
        }

        button, .btn{
            background:#003c3c;
            color:white;
            border:none;
            padding:12px 18px;
            cursor:pointer;
            text-decoration:none;
            display:inline-block;
            font-weight:bold;
            margin:4px 4px 0 0;
        }

        button:hover, .btn:hover{
            background:#005858;
        }

        .remove-btn{
            background:#c00000 !important;
        }

        .remove-btn:hover{
            background:#8f0000 !important;
        }

        .liked-btn{
            background:#005858 !important;
        }

        .out-of-stock{
            color:#c00000;
            font-weight:bold;
            font-size:18px;
        }

        .related-section{
            background:white;
            border:1px solid #ddd;
            box-shadow:0 4px 18px rgba(0,0,0,0.08);
            padding:30px;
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
            font-weight:500;
        }

        .section-title p{
            color:#555;
            font-size:15px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(230px, 1fr));
            gap:24px;
        }

        .card{
            background:white;
            border:1px solid #ddd;
            box-shadow:0 4px 14px rgba(0,0,0,0.07);
            transition:0.25s;
        }

        .card:hover{
            transform:translateY(-4px);
            box-shadow:0 8px 24px rgba(0,0,0,0.12);
        }

        .card-image{
            width:100%;
            height:220px;
            background:#f1f1f1;
            overflow:hidden;
        }

        .card-image img{
            width:100%;
            height:100%;
            object-fit:cover;
            transition:0.3s;
        }

        .card:hover .card-image img{
            transform:scale(1.04);
        }

        .card-info{
            padding:16px;
        }

        .card-info h3{
            font-size:18px;
            margin-bottom:8px;
            min-height:44px;
        }

        .card-category{
            font-size:13px;
            color:#003c3c;
            font-weight:bold;
            margin-bottom:8px;
        }

        .card-price{
            font-size:20px;
            font-weight:bold;
            margin-bottom:8px;
        }

        .mini-meta{
            color:#555;
            font-size:14px;
            margin-bottom:12px;
            line-height:1.6;
        }

        .empty{
            background:white;
            padding:25px;
            color:#555;
            border:1px solid #ddd;
        }

        @media(max-width:950px){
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

            .product-wrapper{
                grid-template-columns:1fr;
                padding:22px;
            }

            .product-image-box{
                height:380px;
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
    <div>PRODUCT DETAILS AND SMART RECOMMENDATIONS</div>
    <div>
        <?php if ($_SESSION['role'] == 'admin') { ?>
            <a href="add_product.php">Add Product</a>
            <a href="admin_orders.php">Manage Orders</a>
        <?php } else { ?>
            <a href="my_orders.php">My Orders</a>
        <?php } ?>
        <a href="view_products.php">Products</a>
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
        <a href="view_products.php">Products</a>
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
    Product interactions help the AHCF system improve your recommendations
</div>

<div class="page-container">

    <div class="breadcrumb">
        <a href="view_products.php">Products</a> / <?php echo htmlspecialchars($product['name']); ?>
    </div>

    <div class="product-wrapper">
        <div class="product-image-box">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
        </div>

        <div class="product-info">

            <?php if (isset($_GET['message']) && $_GET['message'] == 'liked') { ?>
                <div class="notice-success">Product liked successfully.</div>
            <?php } ?>

            <?php if (isset($_GET['message']) && $_GET['message'] == 'already_liked') { ?>
                <div class="notice-warning">You already liked this product.</div>
            <?php } ?>

            <?php if (isset($_GET['message']) && $_GET['message'] == 'unliked') { ?>
                <div class="notice-success">Like removed successfully.</div>
            <?php } ?>

            <?php if (isset($_GET['message']) && $_GET['message'] == 'rated') { ?>
                <div class="notice-success">Your rating has been saved.</div>
            <?php } ?>

            <?php if (isset($_GET['message']) && $_GET['message'] == 'rating_removed') { ?>
                <div class="notice-success">Your rating has been removed.</div>
            <?php } ?>

            <?php if (isset($_GET['message']) && $_GET['message'] == 'no_rating_found') { ?>
                <div class="notice-warning">No rating was found to remove.</div>
            <?php } ?>

            <h1><?php echo htmlspecialchars($product['name']); ?></h1>

            <div class="category">
                Category: <?php echo htmlspecialchars($product['category']); ?>
            </div>

            <p class="description">
                <?php echo htmlspecialchars($product['description']); ?>
            </p>

            <div class="price">
                GHS <?php echo $product['price']; ?>
            </div>

            <div class="stock">
                Stock Available: <?php echo $product['stock']; ?>
            </div>

            <div class="stats-box">
                <p><strong>👍 Total Likes:</strong> <?php echo $total_likes; ?></p>
                <p><strong>⭐ Average Rating:</strong> <?php echo $avg_rating; ?> / 5</p>
                <p><strong>Total Ratings:</strong> <?php echo $total_ratings; ?></p>
                <p><strong>Your Rating:</strong> <?php echo $user_rating > 0 ? $user_rating . " / 5" : "Not rated yet"; ?></p>
            </div>

            <div class="action-box">
                <h3>Like this Product</h3>

                <?php if ($user_liked) { ?>
                    <form action="unlike_product.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="remove-btn">Unlike Product</button>
                    </form>
                <?php } else { ?>
                    <form action="like_product.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="liked-btn">Like Product</button>
                    </form>
                <?php } ?>
            </div>

            <div class="action-box">
                <h3>Rate this Product</h3>

                <form action="rate_product.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                    <label for="rating">Choose Rating</label>
                    <select name="rating" id="rating" required>
                        <option value="">Select</option>
                        <option value="1" <?php if ($user_rating == 1) echo 'selected'; ?>>1</option>
                        <option value="2" <?php if ($user_rating == 2) echo 'selected'; ?>>2</option>
                        <option value="3" <?php if ($user_rating == 3) echo 'selected'; ?>>3</option>
                        <option value="4" <?php if ($user_rating == 4) echo 'selected'; ?>>4</option>
                        <option value="5" <?php if ($user_rating == 5) echo 'selected'; ?>>5</option>
                    </select>

                    <button type="submit">Save Rating</button>
                </form>

                <?php if ($user_rating > 0) { ?>
                    <form action="remove_rating.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <button type="submit" class="remove-btn">Remove Rating</button>
                    </form>
                <?php } ?>
            </div>

            <div class="action-box">
                <h3>Buy this Product</h3>

                <?php if ((int)$product['stock'] > 0) { ?>
                    <form action="buy_product.php" method="POST">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <label for="quantity">Quantity</label>
                        <input type="number" name="quantity" id="quantity" min="1" max="<?php echo $product['stock']; ?>" value="1" required>

                        <button type="submit">Buy Now</button>
                    </form>
                <?php } else { ?>
                    <div class="out-of-stock">Out of stock</div>
                <?php } ?>
            </div>

        </div>
    </div>

    <div class="related-section">
        <div class="section-title">
            <h2>People who liked this also bought</h2>
            <p>Item-based collaborative recommendations</p>
        </div>

        <?php if (!empty($related_products)) { ?>
            <div class="grid">
                <?php foreach ($related_products as $row) { ?>
                    <div class="card">
                        <div class="card-image">
                            <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                        </div>

                        <div class="card-info">
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <div class="card-category">Category: <?php echo htmlspecialchars($row['category']); ?></div>
                            <div class="card-price">GHS <?php echo $row['price']; ?></div>

                            <div class="mini-meta">
                                👍 Likes: <?php echo $row['likes']; ?><br>
                                ⭐ Rating: <?php echo $row['rating'] ? $row['rating'] : '0'; ?> / 5
                            </div>

                            <a class="btn" href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="empty">No related products available yet.</div>
        <?php } ?>
    </div>

</div>

</body>
</html>

<?php
$conn->close();
?>