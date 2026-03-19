<?php
require_once 'config.php';

echo "<h2>Login Debug Tool</h2>";
echo "<style>body{font-family:Arial;padding:20px;background:#0d1117;color:#c9d1d9;} table{border-collapse:collapse;width:100%;margin:20px 0;} th,td{border:1px solid #30363d;padding:10px;text-align:left;} th{background:#161b22;} .success{color:#3fb950;} .error{color:#f85149;} pre{background:#161b22;padding:10px;border-radius:5px;overflow-x:auto;}</style>";

// Check all users
$query = "SELECT id, username, email, password, role FROM users";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<h3>All Users in Database:</h3>";
    echo "<table>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Password Hash</th><th>Test Login</th></tr>";
    
    while ($user = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $user['id'] . "</td>";
        echo "<td>" . htmlspecialchars($user['username']) . "</td>";
        echo "<td>" . htmlspecialchars($user['email']) . "</td>";
        echo "<td>" . $user['role'] . "</td>";
        echo "<td style='font-size:10px;'>" . substr($user['password'], 0, 30) . "...</td>";
        
        // Test password verification
        $test_passwords = [
            'admin123' => 'admin123',
            'seller123' => 'seller123',
            'customer123' => 'customer123'
        ];
        
        $password_works = false;
        $working_password = '';
        
        foreach ($test_passwords as $label => $pwd) {
            if (password_verify($pwd, $user['password'])) {
                $password_works = true;
                $working_password = $pwd;
                break;
            }
        }
        
        if ($password_works) {
            echo "<td class='success'>✓ Password: <strong>$working_password</strong></td>";
        } else {
            echo "<td class='error'>✗ None of the test passwords work</td>";
        }
        
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr>";
    echo "<h3>Fix Passwords:</h3>";
    echo "<p>If passwords don't work, click the button below to reset all passwords:</p>";
    echo "<form method='POST'>";
    echo "<button type='submit' name='fix_passwords' style='background:#3fb950;color:#fff;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;font-size:16px;'>Reset All Passwords</button>";
    echo "</form>";
    
    // Handle password reset
    if (isset($_POST['fix_passwords'])) {
        echo "<h3>Resetting Passwords...</h3>";
        
        $users_to_fix = [
            ['email' => 'admin@eshopping.com', 'password' => 'admin123'],
            ['email' => 'seller@test.com', 'password' => 'seller123'],
            ['email' => 'customer@test.com', 'password' => 'customer123']
        ];
        
        foreach ($users_to_fix as $user_data) {
            $email = $user_data['email'];
            $password = $user_data['password'];
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            
            $update = "UPDATE users SET password = '$hashed' WHERE email = '$email'";
            if (mysqli_query($conn, $update)) {
                echo "<p class='success'>✓ Updated password for $email</p>";
            } else {
                echo "<p class='error'>✗ Failed to update $email: " . mysqli_error($conn) . "</p>";
            }
        }
        
        echo "<p><strong>Passwords have been reset! Refresh this page to verify.</strong></p>";
        echo "<p><a href='login.php' style='color:#58a6ff;'>Go to Login Page</a></p>";
    }
    
} else {
    echo "<p class='error'>Error querying database: " . mysqli_error($conn) . "</p>";
}

echo "<hr>";
echo "<h3>Default Credentials:</h3>";
echo "<ul>";
echo "<li><strong>Admin:</strong> admin@eshopping.com / admin123</li>";
echo "<li><strong>Seller:</strong> seller@test.com / seller123</li>";
echo "<li><strong>Customer:</strong> customer@test.com / customer123</li>";
echo "</ul>";

mysqli_close($conn);
?>
