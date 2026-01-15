<?php
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $mobile = $_POST['mobile_no'];
    $password = $_POST['password'];
    $role = 'student'; // Default role

    // Basic Validation
    if (empty($full_name) || empty($mobile) || empty($password)) {
        die("Please fill all fields.");
    }

    // Validate Mobile Number (Numeric and length check)
    if (!preg_match("/^[0-9]{10}$/", $mobile)) { // Using $mobile
        die("Invalid mobile number format. Must be 10 digits.");
    }

    // Check for existing mobile
    $check = $conn->prepare("SELECT id FROM users WHERE mobile_no = ?"); // Removed email check
    $check->bind_param("s", $mobile); // Using $mobile
    $check->execute();
    $check->store_result(); // Added store_result for num_rows

    if ($check->num_rows > 0) { // Changed to $check->num_rows
        echo "<script>alert('Mobile number already registered!'); window.location.href='register.html';</script>"; // Updated alert message
        $check->close(); // Added close statement
        exit();
    }
    $check->close(); // Added close statement

    // Role is default 'student'
    $role = 'student';

    // Hash Password
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert User
    // Removed email from INSERT
    $stmt = $conn->prepare("INSERT INTO users (full_name, mobile_no, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $full_name, $mobile, $hashed_password, $role); // Using $full_name and $mobile, removed email param

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location.href='login.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
