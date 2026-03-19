<?php
// Test if uploads folder is working
echo "<h2>Upload Folder Test</h2>";

$upload_dir = 'uploads/';

// Check if folder exists
if (!file_exists($upload_dir)) {
    echo "<p style='color: red;'>❌ Uploads folder does NOT exist!</p>";
    echo "<p>Creating folder...</p>";
    
    if (mkdir($upload_dir, 0777, true)) {
        echo "<p style='color: green;'>✓ Uploads folder created successfully!</p>";
    } else {
        echo "<p style='color: red;'>❌ Failed to create uploads folder</p>";
        echo "<p><strong>Solution:</strong> Manually create a folder named 'uploads' in your project root</p>";
    }
} else {
    echo "<p style='color: green;'>✓ Uploads folder exists</p>";
}

// Check if folder is writable
if (is_writable($upload_dir)) {
    echo "<p style='color: green;'>✓ Uploads folder is writable</p>";
} else {
    echo "<p style='color: red;'>❌ Uploads folder is NOT writable</p>";
    echo "<p><strong>Solution:</strong> Right-click 'uploads' folder → Properties → Security → Give 'Full Control' to 'Everyone'</p>";
}

// Check current permissions
$perms = fileperms($upload_dir);
echo "<p>Current permissions: " . substr(sprintf('%o', $perms), -4) . "</p>";

// List files in uploads folder
echo "<h3>Files in uploads folder:</h3>";
$files = scandir($upload_dir);
if (count($files) > 2) { // More than . and ..
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>$file</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p>No files uploaded yet</p>";
}

echo "<br><h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Make sure the uploads folder exists and is writable</li>";
echo "<li><a href='login.php'>Login as seller</a></li>";
echo "<li>Go to seller dashboard</li>";
echo "<li>Try uploading a product with an image</li>";
echo "</ol>";
?>
