<?php
require 'db_connect.php';

echo "<h2>Login Debugger</h2>";

// 1. Check Connection
if ($conn->connect_error) {
    die("<p style='color:red'>Connection Failed: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color:green'>Database Connection: OK</p>";
}

// 2. Count Users
$sql = "SELECT count(*) as count FROM users";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
$count = $row['count'];

echo "<p>Total Users in DB: <strong>$count</strong></p>";

// 3. Check for Admin
$mobile = "0000000000";
$pass_raw = "bsc@2026";

echo "<h3>Checking Admin User ($mobile)</h3>";

$stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE mobile_no = ?");
$stmt->bind_param("s", $mobile);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    $user = $res->fetch_assoc();
    echo "<p style='color:green'>User Found!</p>";
    echo "<ul>";
    echo "<li>ID: " . $user['id'] . "</li>";
    echo "<li>Name: " . $user['full_name'] . "</li>";
    echo "<li>Role: " . $user['role'] . "</li>";
    
    // Verify Password
    if (password_verify($pass_raw, $user['password'])) {
        echo "<li style='color:green'>Password Verification: SUCCESS (matches '$pass_raw')</li>";
    } else {
        echo "<li style='color:red'>Password Verification: FAILED (Hash mismatch)</li>";
        echo "<li>Stored Hash: " . substr($user['password'], 0, 20) . "...</li>";
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>User '$mobile' NOT FOUND in database.</p>";
    echo "<p><strong>Fix:</strong> Please run <a href='setup_admin.php'>setup_admin.php</a> to create the account.</p>";
}

// 4. List All Users (Limit 5)
echo "<h3>All Users (First 5)</h3>";
$sql = "SELECT id, full_name, mobile_no, role FROM users LIMIT 5";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='5'><tr><th>ID</th><th>Name</th><th>Mobile</th><th>Role</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . $row["full_name"] . "</td>";
        echo "<td>" . $row["mobile_no"] . "</td>";
        echo "<td>" . $row["role"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No users found.";
}
?>
