<?php
session_start();
require 'db_connect.php';

// Check Admin Role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.html");
    exit();
}

$message = "";

// Create Manager Logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['create_manager'])) {
    $name = $_POST['manager_name'];

    $mobile = $_POST['manager_mobile'];
    $password = $_POST['manager_password'];
    $role = 'manager';

    // Basic dup check
    $check = $conn->prepare("SELECT id FROM users WHERE mobile_no=?");
    $check->bind_param("s", $mobile);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        $message = "Manager with this mobile already exists.";
    } else {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        // Removed email from INSERT
        $stmt = $conn->prepare("INSERT INTO users (full_name, mobile_no, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $mobile, $hashed, $role);
        if ($stmt->execute()) {
            $message = "Manager account created successfully.";
        } else {
            $message = "Error creating manager: " . $stmt->error;
        }
    }
}

// Fetch Students
// Removed email from SELECT
$students_result = $conn->query("SELECT u.id, u.full_name, sp.resume_url, sp.portfolio_link FROM users u LEFT JOIN student_profiles sp ON u.id = sp.user_id WHERE u.role = 'student'");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>Admin Panel</h3>
            </div>
            <ul class="nav-links">
                <li class="active"><a href="#"><i class="fas fa-users"></i> Students</a></li>
                <!-- <li><a href="#managers"><i class="fas fa-user-tie"></i> Managers</a></li> -->
                <li><a href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="top-bar">
                <h1>Admin Dashboard</h1>
                <div class="user-info">
                   <span>Welcome, Admin</span>
                </div>
            </header>

            <div class="content-wrapper">
                <?php if($message): ?>
                    <div class="alert"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="row">
                    <!-- Create Manager Section -->
                     <div class="col-md-5">
                        <div class="card">
                            <div class="card-header">
                                <h2>Create Manager</h2>
                            </div>
                            <div class="card-body">
                                <form method="POST" class="styled-form">
                                    <input type="hidden" name="create_manager" value="1">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input type="text" name="manager_name" placeholder="Enter name" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Mobile Number</label>
                                        <input type="tel" name="manager_mobile" placeholder="Enter mobile" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" name="manager_password" placeholder="Enter password" required>
                                    </div>
                                    <button type="submit" class="btn-primary full-width">Create Account</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Student List -->
                    <div class="col-md-7">
                        <div class="card">
                            <div class="card-header">
                                <h2>Registered Students</h2>
                            </div>
                            <div class="card-body">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Portfolio</th>
                                            <th>Resume</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = $students_result->fetch_assoc()): ?>
                                        <tr>
                                            <td class="font-weight-bold"><?php echo htmlspecialchars($row['full_name']); ?></td>
                                            <td>
                                                <?php if($row['portfolio_link']): ?>
                                                    <a href="<?php echo htmlspecialchars($row['portfolio_link']); ?>" target="_blank" class="link-btn">View</a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if($row['resume_url']): ?>
                                                    <a href="<?php echo htmlspecialchars($row['resume_url']); ?>" target="_blank" class="link-btn">Download</a>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <button class="btn-small">Share</button>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
