<?php
require_once 'config.php';

$query = "SELECT p.*, u.username as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.stock > 0";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products - E-Shopping</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>E-Shopping</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="products.php" class="active">Products</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>All Products</h2>
        <div class="products-grid">
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <?php if ($product['video']): ?>
                        <video controls class="product-image" style="width: 100%; height: 200px; object-fit: cover;">
                            <source src="uploads/<?php echo $product['video']; ?>" type="video/mp4">
                            Your browser does not support video.
                        </video>
                    <?php elseif ($product['image']): ?>
                        <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image">
                    <?php else: ?>
                        <div class="product-image-placeholder">No Media</div>
                    <?php endif; ?>
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p><?php echo htmlspecialchars($product['description']); ?></p>
                    <p class="price">$<?php echo number_format($product['price'], 2); ?></p>
                    <p>Stock: <?php echo $product['stock']; ?></p>
                    <p>Seller: <?php echo htmlspecialchars($product['seller_name']); ?></p>
                    <a href="checkout.php?product_id=<?php echo $product['id']; ?>" class="btn">Buy Now</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
