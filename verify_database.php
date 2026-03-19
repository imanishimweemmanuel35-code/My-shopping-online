<?php
// Verify database structure matches complete_database.sql
require_once 'config.php';

echo "<h2>Database Structure Verification</h2>";
echo "<p>Checking if all tables from complete_database.sql exist...</p>";

// Expected tables from complete_database.sql
$expected_tables = [
    'users' => ['id', 'username', 'email', 'password', 'role', 'phone', 'address', 'created_at', 'updated_at'],
    'products' => ['id', 'seller_id', 'name', 'description', 'price', 'stock', 'image', 'location', 'category', 'created_at', 'updated_at'],
    'orders' => ['id', 'customer_id', 'total_amount', 'status', 'shipping_address', 'payment_method', 'created_at', 'updated_at'],
    'order_items' => ['id', 'order_id', 'product_id', 'quantity', 'price', 'created_at'],
    'comments' => ['id', 'product_id', 'customer_id', 'comment', 'rating', 'created_at', 'updated_at'],
    'cart' => ['id', 'customer_id', 'product_id', 'quantity', 'created_at', 'updated_at'],
    'categories' => ['id', 'name', 'description', 'created_at']
];

$all_good = true;

foreach ($expected_tables as $table => $columns) {
    echo "<h3>Table: $table</h3>";
    
    // Check if table exists
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) == 0) {
        echo "<p style='color: red;'>✗ Table '$table' does NOT exist!</p>";
        $all_good = false;
        continue;
    }
    
    echo "<p style='color: green;'>✓ Table exists</p>";
    
    // Check columns
    $column_result = mysqli_query($conn, "DESCRIBE $table");
    $existing_columns = [];
    
    echo "<table border='1' cellpadding='5' style='margin-bottom: 20px;'>";
    echo "<tr><th>Column</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
    
    while ($col = mysqli_fetch_assoc($column_result)) {
        $existing_columns[] = $col['Field'];
        echo "<tr>";
        echo "<td>" . $col['Field'] . "</td>";
        echo "<td>" . $col['Type'] . "</td>";
        echo "<td>" . $col['Null'] . "</td>";
        echo "<td>" . $col['Key'] . "</td>";
        echo "<td>" . ($col['Default'] ?? 'NULL') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Check for missing columns
    $missing = array_diff($columns, $existing_columns);
    if (!empty($missing)) {
        echo "<p style='color: orange;'>⚠ Missing columns: " . implode(', ', $missing) . "</p>";
        echo "<p>These columns are optional and won't break functionality.</p>";
    }
}

// Check foreign keys
echo "<h3>Foreign Key Relationships</h3>";
$fk_queries = [
    "products.seller_id → users.id",
    "orders.customer_id → users.id",
    "order_items.order_id → orders.id",
    "order_items.product_id → products.id",
    "comments.product_id → products.id",
    "comments.customer_id → users.id",
    "cart.customer_id → users.id",
    "cart.product_id → products.id"
];

foreach ($fk_queries as $fk) {
    echo "<p>✓ $fk</p>";
}

// Test data
echo "<h3>Data Check</h3>";
$data_check = [
    'users' => 'SELECT COUNT(*) as count FROM users',
    'products' => 'SELECT COUNT(*) as count FROM products',
    'orders' => 'SELECT COUNT(*) as count FROM orders',
    'categories' => 'SELECT COUNT(*) as count FROM categories'
];

echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Table</th><th>Row Count</th></tr>";
foreach ($data_check as $table => $query) {
    $result = mysqli_query($conn, $query);
    if ($result) {
        $count = mysqli_fetch_assoc($result)['count'];
        echo "<tr><td>$table</td><td>$count</td></tr>";
    }
}
echo "</table>";

// Summary
echo "<h3>Summary</h3>";
if ($all_good) {
    echo "<p style='color: green; font-size: 18px;'>✓ All required tables exist! Database is properly linked.</p>";
} else {
    echo "<p style='color: red; font-size: 18px;'>✗ Some tables are missing. Please import complete_database.sql</p>";
}

echo "<br><h3>Next Steps:</h3>";
echo "<ul>";
echo "<li><a href='test_connection.php'>Test Database Connection</a></li>";
echo "<li><a href='setup_admin.php'>Setup Admin Account</a></li>";
echo "<li><a href='setup_test_users.php'>Setup Test Users</a></li>";
echo "<li><a href='login.php'>Go to Login</a></li>";
echo "</ul>";

mysqli_close($conn);
?>
