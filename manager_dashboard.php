<?php
session_start();
require 'db_connect.php';

// Check Manager Role
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'manager' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.html");
    exit();
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT u.full_name, sp.bio, sp.profile_pic, sp.resume_url, sp.portfolio_link 
          FROM users u 
          LEFT JOIN student_profiles sp ON u.id = sp.user_id 
          WHERE u.role = 'student'";

if ($search) {
    $query .= " AND (u.full_name LIKE ? OR sp.bio LIKE ?)";
}

$stmt = $conn->prepare($query);
if ($search) {
    $term = "%$search%";
    $stmt->bind_param("ss", $term, $term);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="main-banner-container">
        <img src="ycis.png" alt="YCIS Logo" class="banner-logo">
    </div>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3>Recruiter View</h3>
            </div>
            <ul class="nav-links">
                <li class="active"><a href="#"><i class="fas fa-search"></i> Talent Pool</a></li>
                <li><a href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <main class="main-content">
            <header class="top-bar">
                <h1>Student Talent Pool</h1>
                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search students..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </header>

            <div class="content-wrapper">
                <div class="student-gallery">
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($student = $result->fetch_assoc()): ?>
                        <div class="student-card">
                            <div class="card-img">
                                <img src="<?php echo !empty($student['profile_pic']) ? htmlspecialchars($student['profile_pic']) : 'default-avatar.png'; ?>" alt="Profile">
                            </div>
                            <div class="card-body">
                                <h3><?php echo htmlspecialchars($student['full_name']); ?></h3>
                                <p class="bio"><?php echo htmlspecialchars(substr($student['bio'], 0, 100)) . '...'; ?></p>
                                <div class="card-actions">
                                    <?php if($student['resume_url']): ?>
                                        <a href="<?php echo htmlspecialchars($student['resume_url']); ?>" class="btn-outline" target="_blank">Resume</a>
                                    <?php endif; ?>
                                    <?php if($student['portfolio_link']): ?>
                                        <a href="<?php echo htmlspecialchars($student['portfolio_link']); ?>" class="btn-primary" target="_blank">Portfolio</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p>No students found.</p>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
