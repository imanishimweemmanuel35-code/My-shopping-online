<?php
// Run this file ONCE to create test users for all roles
require_once 'config.php';

$test_users = [
    [
        'username' => 'seller1',
        'email' => 'seller@test.com',
        'password' => 'seller123',
        'role' => 'seller'
    ],
    [
        'username' => 'customer1',
        'email' => 'customer@test.com',
        'password' => 'customer123',
        'role' => 'customer'
    ]
];

echo "<h2>Creating Test Users...</h2>";

foreach ($test_users as $user) {
    $username = $user['username'];
    $email = $user['email'];
    $password = $user['password'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $role = $user['role'];
    
    // Check if user exists
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($result) > 0) {
        echo "✓ User already exists: $email<br>";
    } else {
        // Insert new user
        $insert_query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
        if (mysqli_query($conn, $insert_query)) {
            echo "✓ Created $role: $email (password: $password)<br>";
        } else {
            echo "✗ Error creating $role: " . mysqli_error($conn) . "<br>";
        }
    }
}

echo "<br><h3>Test User Credentials:</h3>";
echo "<strong>Seller Account:</strong><br>";
echo "Email: seller@test.com<br>";
echo "Password: seller123<br><br>";

echo "<strong>Customer Account:</strong><br>";
echo "Email: customer@test.com<br>";
echo "Password: customer123<br><br>";

echo "<strong>Admin Account:</strong><br>";
echo "Email: admin@eshopping.com<br>";
echo "Password: admin123<br><br>";

echo "<a href='login.php'>Go to Login Page</a>";
?>
