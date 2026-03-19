<?php
require_once '../config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header('Location: ../login.php');
    exit();
}

$seller_id = $_SESSION['user_id'];
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get product details
$query = "SELECT * FROM products WHERE id = $product_id AND seller_id = $seller_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: dashboard.php');
    exit();
}

$product = mysqli_fetch_assoc($result);

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $stock = intval($_POST['stock']);
    
    // Create uploads folder if it doesn't exist
    if (!file_exists('../uploads')) {
        mkdir('../uploads', 0777, true);
    }
    
    // Handle image upload (supports high quality)
    $image_update = "";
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
                // Delete old image if exists
                if ($product['image'] && file_exists('../uploads/' . $product['image'])) {
                    unlink('../uploads/' . $product['image']);
                }
                $image_update = ", image = '$new_filename'";
            }
        }
    }
    
    // Handle video upload
    $video_update = "";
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
                // Delete old video if exists
                if (isset($product['video']) && $product['video'] && file_exists('../uploads/' . $product['video'])) {
                    unlink('../uploads/' . $product['video']);
                }
                $video_update = ", video = '$new_filename'";
            }
        }
    }
    
    $update_query = "UPDATE products SET name = '$name', description = '$description', price = $price, stock = $stock $image_update $video_update WHERE id = $product_id AND seller_id = $seller_id";
    
    if (mysqli_query($conn, $update_query)) {
        $success = "Product updated successfully!";
        // Refresh product data
        $result = mysqli_query($conn, $query);
        $product = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating product: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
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
        <div class="dashboard-section">
            <h2>Edit Product</h2>
            
            <?php if (isset($success)): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($product['image']): ?>
                <div style="margin-bottom: 1rem;">
                    <label>Current Image:</label><br>
                    <img src="../uploads/<?php echo $product['image']; ?>" alt="Product" style="max-width: 200px; border-radius: 5px;">
                </div>
            <?php endif; ?>
            
            <?php if (isset($product['video']) && $product['video']): ?>
                <div style="margin-bottom: 1rem;">
                    <label>Current Video:</label><br>
                    <video controls style="max-width: 300px; border-radius: 5px;">
                        <source src="../uploads/<?php echo $product['video']; ?>" type="video/mp4">
                    </video>
                </div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data" class="product-form">
                <label>Product Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                
                <label>Description:</label>
                <textarea name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                
                <label>Price ($):</label>
                <input type="number" name="price" value="<?php echo $product['price']; ?>" step="0.01" required>
                
                <label>Stock:</label>
                <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required>
                
                <label>Update Image (High Quality Supported):</label>
                <input type="file" name="image" accept="image/*">
                <small>Supported: JPG, PNG, GIF, WEBP, BMP (Max: 50MB) - Optional</small>
                
                <label>Update Video (Optional):</label>
                <input type="file" name="video" accept="video/*">
                <small>Supported: MP4, AVI, MOV, WMV, FLV, MKV, WEBM (Max: 100MB) - Optional</small>
                
                <button type="submit" class="btn">Update Product</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>
