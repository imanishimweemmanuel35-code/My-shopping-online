<?php
// Run this file ONCE after importing database.sql to create/update admin user
require_once 'config.php';

$username = 'admin';
$email = 'admin@eshopping.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$role = 'admin';

// Check if admin exists
$check_query = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
    // Update existing admin
    $update_query = "UPDATE users SET password = '$hashed_password' WHERE email = '$email'";
    if (mysqli_query($conn, $update_query)) {
        echo "✓ Admin password updated successfully!<br>";
    } else {
        echo "✗ Error updating admin: " . mysqli_error($conn) . "<br>";
    }
} else {
    // Insert new admin
    $insert_query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
    if (mysqli_query($conn, $insert_query)) {
        echo "✓ Admin user created successfully!<br>";
    } else {
        echo "✗ Error creating admin: " . mysqli_error($conn) . "<br>";
    }
}

echo "<br><strong>Admin Login Credentials:</strong><br>";
echo "Email: admin@eshopping.com<br>";
echo "Password: admin123<br>";
echo "<br><a href='login.php'>Go to Login Page</a>";
?>
