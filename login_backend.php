<?php
session_start();
require 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mobile_no = $_POST['mobile_no']; // Using mobile_no as username/id
    $password = $_POST['password'];

    if (empty($mobile_no) || empty($password)) {
        die("Please fill all fields.");
    }

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE mobile_no = ?");
    $stmt->bind_param("s", $mobile_no);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $full_name, $hashed_password, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {
            // Password correct
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $full_name;
            $_SESSION['role'] = $role;

            if ($role == 'admin') {
                echo "<script>alert('Login successful! Welcome Admin.'); window.location.href='admin_dashboard.php';</script>";
            } elseif ($role == 'manager') {
                echo "<script>alert('Login successful! Welcome Manager.'); window.location.href='manager_dashboard.php';</script>";
            } else {
                echo "<script>alert('Login successful!'); window.location.href='student_dashboard.php';</script>";
            }
        } else {
            // Password incorrect
            echo "<script>alert('Invalid password.'); window.location.href='login.html';</script>";
        }
    } else {
        // User not found
        echo "<script>alert('User not found.'); window.location.href='login.html';</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
