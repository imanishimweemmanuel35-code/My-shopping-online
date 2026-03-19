<?php
require_once 'config.php';

// Get real statistics from database
$users_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role != 'admin'"))['count'];
$products_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"))['count'];
$sellers_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'seller'"))['count'];
$orders_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];

// Get featured products (latest 3 products)
$featured_query = "SELECT p.*, u.username as seller_name FROM products p 
                   JOIN users u ON p.seller_id = u.id 
                   WHERE p.stock > 0 
                   ORDER BY p.created_at DESC 
                   LIMIT 3";
$featured_products = mysqli_query($conn, $featured_query);

// Get top sellers
$top_sellers_query = "SELECT u.username, COUNT(p.id) as product_count 
                      FROM users u 
                      LEFT JOIN products p ON u.id = p.seller_id 
                      WHERE u.role = 'seller' 
                      GROUP BY u.id 
                      ORDER BY product_count DESC 
                      LIMIT 3";
$top_sellers = mysqli_query($conn, $top_sellers_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shopping - Shop Smart, Live Better</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home-impressive.css">
</head>
<body>
    <!-- Sticky Navigation -->
    <nav class="navbar navbar-sticky">
        <div class="container">
            <div class="nav-brand">
                <span class="brand-icon">🛒</span>
                <h1>E-Shopping</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="products.php">Shop</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-nav-special">Join Free</a></li>
            </ul>
        </div>
    </nav>

    <!-- Full-Width Hero with Overlay -->
    <section class="hero-fullwidth">
        <div class="hero-overlay"></div>
        <div class="container hero-container">
            <div class="hero-badge-new">✨ Trusted by <?php echo $users_count; ?>+ Users</div>
            <h1 class="hero-mega-title">Your Marketplace,<br><span class="gradient-text">Your Way</span></h1>
            <p class="hero-lead">Connect with <?php echo $sellers_count; ?>+ verified sellers. Discover <?php echo $products_count; ?>+ quality products.</p>
            <div class="hero-cta-group">
                <a href="products.php" class="btn-hero-new btn-hero-primary">
                    Start Shopping
                    <span class="btn-icon">→</span>
                </a>
                <a href="register.php" class="btn-hero-new btn-hero-ghost">Become a Seller</a>
            </div>
        </div>
        <div class="hero-scroll-indicator">
            <span>Scroll to explore</span>
            <div class="scroll-arrow">↓</div>
        </div>
    </section>

    <!-- Live Stats Bar -->
    <section class="stats-bar">
        <div class="container">
            <div class="stats-inline">
                <div class="stat-inline-item">
                    <span class="stat-number-inline"><?php echo $products_count; ?>+</span>
                    <span class="stat-label-inline">Products Available</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-inline-item">
                    <span class="stat-number-inline"><?php echo $sellers_count; ?>+</span>
                    <span class="stat-label-inline">Active Sellers</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-inline-item">
                    <span class="stat-number-inline"><?php echo $orders_count; ?>+</span>
                    <span class="stat-label-inline">Orders Completed</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-inline-item">
                    <span class="stat-number-inline">4.8★</span>
                    <span class="stat-label-inline">Customer Rating</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Carousel -->
    <?php if (mysqli_num_rows($featured_products) > 0): ?>
    <section class="featured-carousel">
        <div class="container">
            <div class="section-header-new">
                <h2>Trending Now</h2>
                <a href="products.php" class="link-arrow">View All →</a>
            </div>
            <div class="carousel-grid">
                <?php while ($product = mysqli_fetch_assoc($featured_products)): ?>
                <div class="product-card-new">
                    <div class="product-image-wrapper">
                        <?php if ($product['image']): ?>
                            <img src="uploads/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-img-new">
                        <?php else: ?>
                            <div class="product-placeholder-new">📦</div>
                        <?php endif; ?>
                        <div class="product-badge">New</div>
                    </div>
                    <div class="product-info-new">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-seller">by <?php echo htmlspecialchars($product['seller_name']); ?></p>
                        <div class="product-footer-new">
                            <span class="product-price-new">$<?php echo number_format($product['price'], 2); ?></span>
                            <a href="products.php" class="btn-product-new">View</a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Value Propositions -->
    <section class="value-props">
        <div class="container">
            <h2 class="section-title-center">Why Thousands Choose Us</h2>
            <div class="props-grid">
                <div class="prop-card">
                    <div class="prop-icon-circle">🎯</div>
                    <h3>Curated Selection</h3>
                    <p>Every product is verified. Every seller is trusted. Quality guaranteed.</p>
                </div>
                <div class="prop-card">
                    <div class="prop-icon-circle">⚡</div>
                    <h3>Lightning Fast</h3>
                    <p>Browse, buy, and get it delivered. Simple as that. No hassle.</p>
                </div>
                <div class="prop-card">
                    <div class="prop-icon-circle">🔐</div>
                    <h3>100% Secure</h3>
                    <p>Your data is encrypted. Your payments are protected. Shop worry-free.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dual Path CTA -->
    <section class="dual-path">
        <div class="container">
            <div class="path-grid">
                <div class="path-card path-customer">
                    <div class="path-content">
                        <h3>I want to shop</h3>
                        <p>Discover amazing products from trusted sellers</p>
                        <ul class="path-features">
                            <li>✓ Browse <?php echo $products_count; ?>+ products</li>
                            <li>✓ Secure checkout</li>
                            <li>✓ Fast delivery</li>
                        </ul>
                        <a href="register.php" class="btn-path">Sign Up as Customer</a>
                    </div>
                </div>
                <div class="path-card path-seller">
                    <div class="path-content">
                        <h3>I want to sell</h3>
                        <p>Start your business and reach thousands of customers</p>
                        <ul class="path-features">
                            <li>✓ Easy product listing</li>
                            <li>✓ Manage inventory</li>
                            <li>✓ Track sales</li>
                        </ul>
                        <a href="register.php" class="btn-path">Sign Up as Seller</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Top Sellers -->
    <?php if (mysqli_num_rows($top_sellers) > 0): ?>
    <section class="top-sellers-section">
        <div class="container">
            <h2 class="section-title-center">Top Sellers This Month</h2>
            <div class="sellers-grid">
                <?php $rank = 1; while ($seller = mysqli_fetch_assoc($top_sellers)): ?>
                <div class="seller-card">
                    <div class="seller-rank">#<?php echo $rank++; ?></div>
                    <div class="seller-avatar"><?php echo strtoupper(substr($seller['username'], 0, 1)); ?></div>
                    <h4><?php echo htmlspecialchars($seller['username']); ?></h4>
                    <p><?php echo $seller['product_count']; ?> Products</p>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Final CTA -->
    <section class="final-cta">
        <div class="container">
            <h2>Ready to Get Started?</h2>
            <p>Join our community of happy shoppers and successful sellers</p>
            <a href="register.php" class="btn-final-cta">Create Free Account</a>
        </div>
    </section>

    <!-- Modern Footer -->
    <footer class="footer-new">
        <div class="container">
            <div class="footer-grid-new">
                <div class="footer-brand">
                    <h3>E-Shopping</h3>
                    <p>Your trusted marketplace since 2024</p>
                </div>
                <div class="footer-links-group">
                    <div class="footer-col-new">
                        <h4>Shop</h4>
                        <a href="products.php">All Products</a>
                        <a href="products.php">Categories</a>
                    </div>
                    <div class="footer-col-new">
                        <h4>Account</h4>
                        <a href="login.php">Login</a>
                        <a href="register.php">Register</a>
                    </div>
                    <div class="footer-col-new">
                        <h4>Support</h4>
                        <a href="#">Help Center</a>
                        <a href="#">Contact</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom-new">
                <p>&copy; 2024 E-Shopping. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
