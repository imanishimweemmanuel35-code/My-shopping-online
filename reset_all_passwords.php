<?php
require_once 'config.php';

echo "<!DOCTYPE html>
<html>
<head>
    <title>Password Reset Tool</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #0d1117; color: #c9d1d9; }
        .success { color: #3fb950; font-size: 18px; margin: 10px 0; }
        .error { color: #f85149; font-size: 18px; margin: 10px 0; }
        .info { background: #161b22; padding: 20px; border-radius: 8px; margin: 20px 0; }
        h1 { color: #58a6ff; }
        a { color: #58a6ff; text-decoration: none; font-size: 18px; }
        a:hover { text-decoration: underline; }
        .credentials { background: #161b22; padding: 15px; border-left: 4px solid #3fb950; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>🔐 Password Reset Tool</h1>";

// Define users with their correct passwords
$users = [
    [
        'username' => 'admin',
        'email' => 'admin@eshopping.com',
        'password' => 'admin123',
        'role' => 'admin'
    ],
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

echo "<h2>Resetting all user passwords...</h2>";

foreach ($users as $user) {
    $username = $user['username'];
    $email = $user['email'];
    $password = $user['password'];
    $role = $user['role'];
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Check if user exists
    $check = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check);
    
    if (mysqli_num_rows($result) > 0) {
        // Update existing user
        $update = "UPDATE users SET username = '$username', password = '$hashed_password', role = '$role' WHERE email = '$email'";
        if (mysqli_query($conn, $update)) {
            echo "<div class='success'>✓ Updated: $email</div>";
        } else {
            echo "<div class='error'>✗ Failed to update $email: " . mysqli_error($conn) . "</div>";
        }
    } else {
        // Insert new user
        $insert = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
        if (mysqli_query($conn, $insert)) {
            echo "<div class='success'>✓ Created: $email</div>";
        } else {
            echo "<div class='error'>✗ Failed to create $email: " . mysqli_error($conn) . "</div>";
        }
    }
}

echo "<div class='info'>
    <h2>✅ Password Reset Complete!</h2>
    <p>All passwords have been reset. Use these credentials to login:</p>
    
    <div class='credentials'>
        <strong>👤 Admin Account:</strong><br>
        Email: <strong>admin@eshopping.com</strong><br>
        Password: <strong>admin123</strong>
    </div>
    
    <div class='credentials'>
        <strong>🏪 Seller Account:</strong><br>
        Email: <strong>seller@test.com</strong><br>
        Password: <strong>seller123</strong>
    </div>
    
    <div class='credentials'>
        <strong>🛒 Customer Account:</strong><br>
        Email: <strong>customer@test.com</strong><br>
        Password: <strong>customer123</strong>
    </div>
    
    <p style='margin-top: 30px;'>
        <a href='login.php'>→ Go to Login Page</a>
    </p>
</div>";

// Verify the passwords work
echo "<h2>Verification Test:</h2>";
foreach ($users as $user) {
    $email = $user['email'];
    $password = $user['password'];
    
    $query = "SELECT password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            echo "<div class='success'>✓ $email - Password verified successfully!</div>";
        } else {
            echo "<div class='error'>✗ $email - Password verification FAILED!</div>";
        }
    }
}

mysqli_close($conn);

echo "</body></html>";
?>
