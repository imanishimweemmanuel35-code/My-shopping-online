<?php
require_once 'config.php';

echo "<h2>Database Structure Check</h2>";
echo "<style>body{font-family:Arial;padding:20px;background:#0d1117;color:#c9d1d9;} table{border-collapse:collapse;width:100%;margin:20px 0;} th,td{border:1px solid #30363d;padding:10px;text-align:left;} th{background:#161b22;} .success{color:#3fb950;} .error{color:#f85149;}</style>";

// Check if products table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'products'");
if (mysqli_num_rows($result) > 0) {
    echo "<p class='success'>✓ Products table exists</p>";
    
    // Check columns in products table
    $columns = mysqli_query($conn, "SHOW COLUMNS FROM products");
    echo "<h3>Products Table Structure:</h3>";
    echo "<table>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    $has_video_column = false;
    while ($col = mysqli_fetch_assoc($columns)) {
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
        
        if ($col['Field'] == 'video') {
            $has_video_column = true;
        }
    }
    echo "</table>";
    
    // Check if video column exists
    if ($has_video_column) {
        echo "<p class='success'>✓ Video column exists - You can upload videos!</p>";
    } else {
        echo "<p class='error'>✗ Video column is MISSING</p>";
        echo "<p><strong>Action Required:</strong> Run this SQL command in phpMyAdmin:</p>";
        echo "<pre style='background:#161b22;padding:15px;border-radius:5px;'>ALTER TABLE products ADD COLUMN video VARCHAR(255) AFTER image;</pre>";
        echo "<p>Or import the file: <code>add_video_column.sql</code></p>";
    }
    
    // Check existing products
    $products = mysqli_query($conn, "SELECT id, name, image, seller_id FROM products");
    $product_count = mysqli_num_rows($products);
    
    echo "<h3>Existing Products ($product_count):</h3>";
    if ($product_count > 0) {
        echo "<table>";
        echo "<tr><th>ID</th><th>Name</th><th>Image</th><th>Image Exists?</th><th>Seller ID</th></tr>";
        
        while ($product = mysqli_fetch_assoc($products)) {
            $image_exists = $product['image'] && file_exists('uploads/' . $product['image']);
            echo "<tr>";
            echo "<td>" . $product['id'] . "</td>";
            echo "<td>" . htmlspecialchars($product['name']) . "</td>";
            echo "<td>" . ($product['image'] ?? 'No image') . "</td>";
            echo "<td>" . ($image_exists ? "<span class='success'>✓ Yes</span>" : "<span class='error'>✗ No</span>") . "</td>";
            echo "<td>" . $product['seller_id'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No products found. Upload your first product!</p>";
    }
    
} else {
    echo "<p class='error'>✗ Products table does NOT exist</p>";
    echo "<p>Please run the complete_database.sql file to create the database structure.</p>";
}

echo "<hr>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>If video column is missing, add it using the SQL command above</li>";
echo "<li><a href='login.php' style='color:#58a6ff;'>Login as seller</a> (seller@test.com / seller123)</li>";
echo "<li>Go to Seller Dashboard and upload products</li>";
echo "<li><a href='products.php' style='color:#58a6ff;'>View products page</a> to see your uploads</li>";
echo "</ol>";

mysqli_close($conn);
?>
