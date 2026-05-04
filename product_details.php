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

/*
|--------------------------------------------------------------------------
| Log product view
|--------------------------------------------------------------------------
*/
$insert_view = "INSERT INTO user_interactions (user_id, product_id, interaction_type)
                VALUES ('$user_id', '$product_id', 'view')";
$conn->query($insert_view);

/*
|--------------------------------------------------------------------------
| Load current product
|--------------------------------------------------------------------------
*/
$sql = "SELECT * FROM products WHERE id = '$product_id'";
$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}

if ($result->num_rows == 0) {
    echo "Product not found.";
    exit();
}

$product = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| Likes and ratings summary
|--------------------------------------------------------------------------
*/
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

/*
|--------------------------------------------------------------------------
| Current user's rating and like status
|--------------------------------------------------------------------------
*/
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

/*
|--------------------------------------------------------------------------
| Related products:
| People who liked this also bought / liked
|--------------------------------------------------------------------------
|
| Logic:
| 1. Find users who liked or purchased this product
| 2. Find other products those users liked or purchased
| 3. Count strength of overlap
|--------------------------------------------------------------------------
*/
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

/*
|--------------------------------------------------------------------------
| Fallback: same category products
|--------------------------------------------------------------------------
*/
if (empty($related_products)) {
    $fallback_sql = "
        SELECT
            p.*,
            COALESCE((SELECT COUNT(*) FROM product_likes pl WHERE pl.product_id = p.id), 0) AS likes,
            COALESCE((SELECT ROUND(AVG(pr.rating),1) FROM product_ratings pr WHERE pr.product_id = p.id), 0) AS rating
        FROM products p
        WHERE p.category = '" . $conn->real_escape_string($product['category']) . "'
        AND p.id != '$product_id'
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
            max-width:1100px;
            margin:40px auto 20px;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            display:flex;
            gap:30px;
            align-items:flex-start;
        }

        .image-box{
            flex:1;
        }

        .image-box img{
            width:100%;
            max-width:420px;
            height:420px;
            object-fit:cover;
            border-radius:12px;
        }

        .info{
            flex:1;
        }

        .info h2{
            margin-bottom:15px;
            color:#0f172a;
            font-size:32px;
        }

        .info p{
            color:#475569;
            line-height:1.7;
            margin-bottom:15px;
            font-size:16px;
        }

        .category{
            font-size:16px;
            font-weight:bold;
            color:#0f172a;
            margin-bottom:10px;
        }

        .price{
            font-size:28px;
            font-weight:bold;
            color:#2563eb;
            margin-bottom:15px;
        }

        .stock{
            font-size:18px;
            color:#0f172a;
            margin-bottom:20px;
        }

        .meta{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            padding:15px;
            border-radius:12px;
            margin-bottom:20px;
        }

        .meta p{
            margin-bottom:8px;
            color:#0f172a;
        }

        .message{
            background:#dcfce7;
            color:#166534;
            padding:12px 16px;
            border-radius:8px;
            margin-bottom:20px;
            font-weight:bold;
        }

        .warning{
            background:#fef3c7;
            color:#92400e;
            padding:12px 16px;
            border-radius:8px;
            margin-bottom:20px;
            font-weight:bold;
        }

        .section-box{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            padding:18px;
            border-radius:12px;
            margin-bottom:20px;
        }

        .section-box h3{
            margin-bottom:12px;
            color:#0f172a;
        }

        .buy-form label,
        .rate-form label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
            color:#0f172a;
        }

        .buy-form input,
        .rate-form select{
            width:140px;
            padding:12px;
            margin-bottom:15px;
            border:1px solid #cbd5e1;
            border-radius:8px;
            font-size:16px;
        }

        .buy-form button,
        .rate-form button,
        .like-form button,
        .remove-rating-form button{
            display:inline-block;
            background:#2563eb;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            font-size:15px;
            font-weight:bold;
            cursor:pointer;
            margin-right:8px;
            margin-bottom:8px;
        }

        .buy-form button:hover,
        .rate-form button:hover,
        .like-form button:hover,
        .remove-rating-form button:hover{
            background:#1d4ed8;
        }

        .liked-btn{
            background:#16a34a !important;
        }

        .liked-btn:hover{
            background:#15803d !important;
        }

        .remove-btn{
            background:#dc2626 !important;
        }

        .remove-btn:hover{
            background:#b91c1c !important;
        }

        .out-of-stock{
            color:red;
            font-weight:bold;
            font-size:18px;
        }

        .related-section{
            max-width:1100px;
            margin:0 auto 40px;
            background:white;
            padding:30px;
            border-radius:16px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
        }

        .related-section h2{
            color:#0f172a;
            margin-bottom:20px;
        }

        .grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(220px, 1fr));
            gap:20px;
        }

        .card{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:14px;
            padding:15px;
            text-align:center;
        }

        .card img{
            width:100%;
            height:180px;
            object-fit:cover;
            border-radius:10px;
            margin-bottom:10px;
        }

        .card h3{
            color:#0f172a;
            margin-bottom:8px;
            font-size:18px;
        }

        .card p{
            color:#475569;
            font-size:14px;
            margin-bottom:8px;
        }

        .card .price{
            font-size:18px;
            margin-bottom:8px;
        }

        .mini-meta{
            font-size:13px;
            color:#334155;
            margin-bottom:10px;
            line-height:1.6;
        }

        .card a{
            display:inline-block;
            text-decoration:none;
            background:#2563eb;
            color:white;
            padding:10px 14px;
            border-radius:8px;
            font-weight:bold;
        }

        .card a:hover{
            background:#1d4ed8;
        }

        .empty{
            color:#64748b;
            font-size:16px;
        }
    </style>
</head>
<body>

<div class="header">
    <div><strong>Product Details</strong></div>
    <div>
        <a href="view_products.php">Back to Products</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="image-box">
        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product Image">
    </div>

    <div class="info">
        <?php if (isset($_GET['message']) && $_GET['message'] == 'liked') { ?>
            <div class="message">Product liked successfully.</div>
        <?php } ?>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'already_liked') { ?>
            <div class="warning">You already liked this product.</div>
        <?php } ?>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'unliked') { ?>
            <div class="message">Like removed successfully.</div>
        <?php } ?>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'rated') { ?>
            <div class="message">Your rating has been saved.</div>
        <?php } ?>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'rating_removed') { ?>
            <div class="message">Your rating has been removed.</div>
        <?php } ?>
        <?php if (isset($_GET['message']) && $_GET['message'] == 'no_rating_found') { ?>
            <div class="warning">No rating was found to remove.</div>
        <?php } ?>

        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <div class="category">Category: <?php echo htmlspecialchars($product['category']); ?></div>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <div class="price">GHS <?php echo $product['price']; ?></div>
        <div class="stock">Stock Available: <?php echo $product['stock']; ?></div>

        <div class="meta">
            <p><strong>Total Likes:</strong> <?php echo $total_likes; ?></p>
            <p><strong>Average Rating:</strong> <?php echo $avg_rating; ?> / 5</p>
            <p><strong>Total Ratings:</strong> <?php echo $total_ratings; ?></p>
            <p><strong>Your Rating:</strong> <?php echo $user_rating > 0 ? $user_rating . " / 5" : "Not rated yet"; ?></p>
        </div>

        <div class="section-box">
            <h3>Like this Product</h3>
            <?php if ($user_liked) { ?>
                <form class="like-form" action="unlike_product.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="remove-btn">Unlike Product</button>
                </form>
            <?php } else { ?>
                <form class="like-form" action="like_product.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="liked-btn">Like Product</button>
                </form>
            <?php } ?>
        </div>

        <div class="section-box">
            <h3>Rate this Product</h3>
            <form class="rate-form" action="rate_product.php" method="POST">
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
                <form class="remove-rating-form" action="remove_rating.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="remove-btn">Remove Rating</button>
                </form>
            <?php } ?>
        </div>

        <div class="section-box">
            <h3>Buy this Product</h3>
            <?php if ((int)$product['stock'] > 0) { ?>
                <form class="buy-form" action="buy_product.php" method="POST">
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
    <h2>People who liked this also bought</h2>

    <?php if (!empty($related_products)) { ?>
        <div class="grid">
            <?php foreach ($related_products as $row) { ?>
                <div class="card">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Product Image">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['category']); ?></p>
                    <div class="price">GHS <?php echo $row['price']; ?></div>
                    <div class="mini-meta">
                        Likes: <?php echo $row['likes']; ?><br>
                        Rating: <?php echo $row['rating'] ? $row['rating'] : '0'; ?> / 5
                    </div>
                    <a href="product_details.php?id=<?php echo $row['id']; ?>">View Item</a>
                </div>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="empty">No related products available yet.</div>
    <?php } ?>
</div>

</body>
</html>
<?php
$conn->close();
?>