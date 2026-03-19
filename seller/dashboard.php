<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header('Location: ../login.php');
    exit();
}

$seller_id = $_SESSION['user_id'];
$products_query = "SELECT * FROM products WHERE seller_id = $seller_id";
$products_result = mysqli_query($conn, $products_query);

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_product'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    $image = null;
    $video = null;
    
    // Create uploads folder if it doesn't exist
    if (!file_exists('../uploads')) {
        mkdir('../uploads', 0777, true);
    }
    
    // Handle image upload (supports high quality)
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed_images = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
        $filename = $_FILES['image']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['image']['size'];
        
        // Allow up to 50MB for images
        if (in_array($filetype, $allowed_images) && $filesize <= 50 * 1024 * 1024) {
            $new_filename = 'img_' . uniqid() . '.' . $filetype;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    // Handle video upload
    if (isset($_FILES['video']) && $_FILES['video']['error'] == 0) {
        $allowed_videos = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'mkv', 'webm'];
        $filename = $_FILES['video']['name'];
        $filetype = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $filesize = $_FILES['video']['size'];
        
        // Allow up to 100MB for videos
        if (in_array($filetype, $allowed_videos) && $filesize <= 100 * 1024 * 1024) {
            $new_filename = 'vid_' . uniqid() . '.' . $filetype;
            $upload_path = '../uploads/' . $new_filename;
            
            if (move_uploaded_file($_FILES['video']['tmp_name'], $upload_path)) {
                $video = $new_filename;
            }
        }
    }
    
    // Insert product with image and video
    if ($image && $video) {
        $query = "INSERT INTO products (seller_id, name, description, price, stock, image, video) VALUES ($seller_id, '$name', '$description', $price, $stock, '$image', '$video')";
    } elseif ($image) {
        $query = "INSERT INTO products (seller_id, name, description, price, stock, image) VALUES ($seller_id, '$name', '$description', $price, $stock, '$image')";
    } elseif ($video) {
        $query = "INSERT INTO products (seller_id, name, description, price, stock, video) VALUES ($seller_id, '$name', '$description', $price, $stock, '$video')";
    } else {
        $query = "INSERT INTO products (seller_id, name, description, price, stock) VALUES ($seller_id, '$name', '$description', $price, $stock)";
    }
    
    if (mysqli_query($conn, $query)) {
        $success = "Product added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
    
    // Refresh product list
    $products_result = mysqli_query($conn, $products_query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1>Seller Dashboard</h1>
            <ul class="nav-links">
                <li><a href="dashboard.php">My Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        
        <div class="dashboard-section">
            <h3>Add New Product</h3>
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST" enctype="multipart/form-data" class="product-form">
                <label>Product Name:</label>
                <input type="text" name="name" placeholder="Product Name" required>
                
                <label>Description:</label>
                <textarea name="description" placeholder="Description" required></textarea>
                
                <label>Price ($):</label>
                <input type="number" name="price" placeholder="Price" step="0.01" required>
                
                <label>Stock:</label>
                <input type="number" name="stock" placeholder="Stock" required>
                
                <label>Product Image (High Quality Supported):</label>
                <input type="file" name="image" accept="image/*">
                <small>Supported: JPG, PNG, GIF, WEBP, BMP (Max: 50MB)</small>
                
                <label>Product Video (Optional):</label>
                <input type="file" name="video" accept="video/*">
                <small>Supported: MP4, AVI, MOV, WMV, FLV, MKV, WEBM (Max: 100MB)</small>
                
                <button type="submit" name="add_product" class="btn">Add Product</button>
            </form>
        </div>

        <div class="dashboard-section">
            <h3>My Products</h3>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Media</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($products_result)): ?>
                        <tr>
                            <td><?php echo $product['id']; ?></td>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img src="../uploads/<?php echo $product['image']; ?>" alt="Product" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                <?php elseif ($product['video']): ?>
                                    <span style="font-size: 2rem;">🎥</span>
                                <?php else: ?>
                                    <span>No media</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td><?php echo $product['stock']; ?></td>
                            <td>
                                <a href="edit_product.php?id=<?php echo $product['id']; ?>">Edit</a> |
                                <a href="delete_product.php?id=<?php echo $product['id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>
