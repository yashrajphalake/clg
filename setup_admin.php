<?php
require 'db_connect.php';

$full_name = "System Admin";
$email = "bcs@clg.com";
$password_raw = "bsc@2026";
$mobile_no = "0000000000"; // Dummy mobile for admin
$role = "admin";

// 1. Hash the password
$password_hash = password_hash($password_raw, PASSWORD_BCRYPT);

// 2. Check if user exists (by mobile)
$check = $conn->prepare("SELECT id FROM users WHERE mobile_no = ?");
$check->bind_param("s", $mobile_no);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    // Update existing
    $stmt = $conn->prepare("UPDATE users SET password = ?, role = ?, full_name = ? WHERE mobile_no = ?");
    $stmt->bind_param("ssss", $password_hash, $role, $full_name, $mobile_no);
    if ($stmt->execute()) {
        echo "Admin account UPDATED successfully.<br>";
        echo "Mobile: $mobile_no<br>";
        echo "Password: $password_raw";
    } else {
        echo "Error updating admin: " . $stmt->error;
    }
} else {
    // Insert new
    // Removed email from INSERT
    $stmt = $conn->prepare("INSERT INTO users (full_name, mobile_no, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $mobile_no, $password_hash, $role);
    if ($stmt->execute()) {
        echo "Admin account CREATED successfully.<br>";
        echo "Mobile: $mobile_no<br>";
        echo "Password: $password_raw";
    } else {
        echo "Error creating admin: " . $stmt->error;
    }
}
?>
