<?php
// This file generates a password hash for admin123
// Run this file once to get the correct hash, then update database.sql

$password = "admin123";
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password: " . $password . "<br>";
echo "Hash: " . $hash . "<br><br>";

// Test verification
if (password_verify($password, $hash)) {
    echo "✓ Verification works!<br>";
} else {
    echo "✗ Verification failed!<br>";
}

// Also generate hash for a simple password
$simple_password = "admin";
$simple_hash = password_hash($simple_password, PASSWORD_DEFAULT);
echo "<br>Simple Password: " . $simple_password . "<br>";
echo "Simple Hash: " . $simple_hash . "<br>";
?>
