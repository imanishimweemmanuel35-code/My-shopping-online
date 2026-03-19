<?php
// Test database connection and check setup
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'eshopping');

// Test connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);

if (!$conn) {
    echo "✗ Connection failed: " . mysqli_connect_error() . "<br>";
    die();
} else {
    echo "✓ Connected to MySQL server<br>";
}

// Check if database exists
$db_check = mysqli_select_db($conn, DB_NAME);
if (!$db_check) {
    echo "✗ Database 'eshopping' does not exist!<br>";
    echo "<strong>Solution:</strong> Import the database.sql file in phpMyAdmin<br>";
    die();
} else {
    echo "✓ Database 'eshopping' exists<br>";
}

// Check if tables exist
$tables = ['users', 'products', 'orders', 'order_items'];
echo "<br><h3>Checking Tables:</h3>";
foreach ($tables as $table) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$table'");
    if (mysqli_num_rows($result) > 0) {
        echo "✓ Table '$table' exists<br>";
    } else {
        echo "✗ Table '$table' missing!<br>";
    }
}

// Check users
echo "<br><h3>Checking Users:</h3>";
$users_query = "SELECT id, username, email, role FROM users";
$users_result = mysqli_query($conn, $users_query);

if ($users_result) {
    $user_count = mysqli_num_rows($users_result);
    echo "Total users: $user_count<br><br>";
    
    if ($user_count > 0) {
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>";
        while ($user = mysqli_fetch_assoc($users_result)) {
            echo "<tr>";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['email'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "✗ No users found in database!<br>";
        echo "<strong>Solution:</strong> Run setup_admin.php or setup_test_users.php<br>";
    }
} else {
    echo "✗ Error querying users: " . mysqli_error($conn) . "<br>";
}

echo "<br><h3>Next Steps:</h3>";
echo "1. If database doesn't exist: Import database.sql in phpMyAdmin<br>";
echo "2. If no users exist: <a href='setup_admin.php'>Run setup_admin.php</a> or <a href='setup_test_users.php'>Run setup_test_users.php</a><br>";
echo "3. If everything looks good: <a href='login.php'>Go to Login Page</a><br>";

mysqli_close($conn);
?>
