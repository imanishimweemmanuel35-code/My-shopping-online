<?php
// This script will fix all user passwords
require_once 'config.php';

echo "<h2>Password Fix Script</h2>";
echo "<p>Updating all user passwords with fresh hashes...</p><br>";

// Define users with their passwords
$users = [
    [
        'email' => 'admin@eshopping.com',
        'username' => 'admin',
        'password' => 'admin123',
        'role' => 'admin'
    ],
    [
        'email' => 'seller@test.com',
        'username' => 'seller1',
        'password' => 'seller123',
        'role' => 'seller'
    ],
    [
        'email' => 'customer@test.com',
        'username' => 'customer1',
        'password' => 'customer123',
        'role' => 'customer'
    ]
];

foreach ($users as $user) {
    $email = $user['email'];
    $username = $user['username'];
    $plain_password = $user['password'];
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
    $role = $user['role'];
    
    // Check if user exists
    $check_query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($result) > 0) {
        // Update existing user
        $update_query = "UPDATE users SET password = '$hashed_password', username = '$username', role = '$role' WHERE email = '$email'";
        if (mysqli_query($conn, $update_query)) {
            echo "✓ Updated: <strong>$email</strong> (Password: $plain_password)<br>";
            
            // Verify the password works
            $verify_query = "SELECT password FROM users WHERE email = '$email'";
            $verify_result = mysqli_query($conn, $verify_query);
            $stored_hash = mysqli_fetch_assoc($verify_result)['password'];
            
            if (password_verify($plain_password, $stored_hash)) {
                echo "&nbsp;&nbsp;&nbsp;✓ Password verification: <span style='color: green;'>SUCCESS</span><br>";
            } else {
                echo "&nbsp;&nbsp;&nbsp;✗ Password verification: <span style='color: red;'>FAILED</span><br>";
            }
        } else {
            echo "✗ Error updating $email: " . mysqli_error($conn) . "<br>";
        }
    } else {
        // Insert new user
        $insert_query = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', '$role')";
        if (mysqli_query($conn, $insert_query)) {
            echo "✓ Created: <strong>$email</strong> (Password: $plain_password)<br>";
        } else {
            echo "✗ Error creating $email: " . mysqli_error($conn) . "<br>";
        }
    }
    echo "<br>";
}

echo "<hr>";
echo "<h3>Login Credentials:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #34495e; color: white;'>";
echo "<th>Role</th><th>Email</th><th>Password</th></tr>";

echo "<tr><td>Admin</td><td>admin@eshopping.com</td><td>admin123</td></tr>";
echo "<tr><td>Seller</td><td>seller@test.com</td><td>seller123</td></tr>";
echo "<tr><td>Customer</td><td>customer@test.com</td><td>customer123</td></tr>";
echo "</table>";

echo "<br><br>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Try logging in with any of the accounts above</li>";
echo "<li><a href='login.php' style='color: blue;'>Go to Login Page</a></li>";
echo "<li>If it still doesn't work, check the error message on login page</li>";
echo "</ol>";

echo "<br>";
echo "<p><strong>Note:</strong> You can delete this file after passwords are fixed for security.</p>";

mysqli_close($conn);
?>
