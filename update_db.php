<?php
require 'db_connect.php';

echo "<h2>Database Update: Dropping Email Column</h2>";

// 1. Drop 'email' column from 'users' table
try {
    $check = $conn->query("SHOW COLUMNS FROM users LIKE 'email'");
    if ($check->num_rows > 0) {
        $sql = "ALTER TABLE users DROP COLUMN email";
        if ($conn->query($sql) === TRUE) {
            echo "<p style='color:green'>&#10004; Dropped 'email' column from users table.</p>";
        } else {
            echo "<p style='color:red'>&#10006; Error dropping 'email': " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:blue'>&#8505; 'email' column does not exist.</p>";
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Update Complete. The website now uses Mobile Number only.</h3>";
echo "<a href='register.html'>Go to Register</a>";
?>
