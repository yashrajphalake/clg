<?php
session_start();
require 'db_connect.php';

// Check if user is logged in and is a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
    header("Location: login.html");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Handle Profile Update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bio = $_POST['bio'];
    $portfolio_link = $_POST['portfolio_link'];
    
    // File Upload Paths
    $upload_dir = "uploads/";
    if (!file_exists($upload_dir)) {
        if (!mkdir($upload_dir, 0777, true)) {
            $message = "Error: Failed to create uploads directory.";
        }
    }
    
    // Profile Pic Upload
    $profile_pic_path = "";
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = basename($_FILES['profile_pic']['name']);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = "pic_" . $user_id . "_" . time() . "." . $ext;
            $destination = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
                $profile_pic_path = $destination;
            } else {
                $message = "Error: Failed to move uploaded file.";
            }
        } else {
            $message = "Invalid image format. Allowed: JPG, JPEG, PNG, GIF.";
        }
    }

    // Resume Upload (PDF only)
    $resume_path = "";
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $allowed = ['pdf'];
        $filename = $_FILES['resume']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_filename = "resume_" . time() . "_" . $user_id . "." . $ext;
            $destination = $upload_dir . $new_filename;
            if (move_uploaded_file($_FILES['resume']['tmp_name'], $destination)) {
                $resume_path = $destination;
            }
        } else {
            $message .= " Invalid resume format (PDF only).";
        }
    }

    // Update Database
    // First check if profile exists
    $check = $conn->prepare("SELECT id FROM student_profiles WHERE user_id = ?");
    $check->bind_param("i", $user_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Update
        $query = "UPDATE student_profiles SET bio=?, portfolio_link=?";
        $params = [$bio, $portfolio_link];
        $types = "ss";

        if ($profile_pic_path) {
            $query .= ", profile_pic=?";
            $params[] = $profile_pic_path;
            $types .= "s";
        }
        if ($resume_path) {
            $query .= ", resume_url=?";
            $params[] = $resume_path;
            $types .= "s";
        }
        $query .= " WHERE user_id=?";
        $params[] = $user_id;
        $types .= "i";

        $stmt = $conn->prepare($query);
        $stmt->bind_param($types, ...$params);
    } else {
        // Insert
        // Note: For insert we need to handle if files aren't uploaded but are optional? 
        // Assuming we just insert what we have.
        $stmt = $conn->prepare("INSERT INTO student_profiles (user_id, bio, portfolio_link, profile_pic, resume_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $user_id, $bio, $portfolio_link, $profile_pic_path, $resume_path);
    }

    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile: " . $stmt->error;
    }
}

// Fetch Current Profile Data
$stmt = $conn->prepare("SELECT u.full_name, sp.bio, sp.portfolio_link, sp.profile_pic, sp.resume_url FROM users u LEFT JOIN student_profiles sp ON u.id = sp.user_id WHERE u.id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_data = $stmt->get_result()->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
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
                <h3>Student Panel</h3>
            </div>
            <ul class="nav-links">
                <li class="active"><a href="#"><i class="fas fa-user"></i> My Profile</a></li>
                <!-- <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li> -->
                <li><a href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-bar">
                <h1>Welcome, <?php echo htmlspecialchars($user_data['full_name']); ?></h1>
            </header>

            <div class="content-wrapper">
                <?php if($message): ?>
                    <div class="alert"><?php echo $message; ?></div>
                <?php endif; ?>

                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-img-container">
                            <?php 
                                $pic = !empty($user_data['profile_pic']) ? $user_data['profile_pic'] : 'default-avatar.png'; // You might need a default avatar
                            ?>
                            <img src="<?php echo htmlspecialchars($pic); ?>" alt="Profile Picture" class="profile-img">
                        </div>
                        <div class="profile-info">
                            <h2><?php echo htmlspecialchars($user_data['full_name']); ?></h2>
                             <!-- Removed Email Display -->
                        </div>
                    </div>

                    <form action="student_dashboard.php" method="POST" enctype="multipart/form-data" class="profile-form">
                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" rows="4"><?php echo htmlspecialchars($user_data['bio'] ?? ''); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label>Portfolio Link</label>
                            <input type="url" name="portfolio_link" value="<?php echo htmlspecialchars($user_data['portfolio_link'] ?? ''); ?>" placeholder="https://myportfolio.com">
                        </div>

                        <div class="form-group">
                            <label>Change Profile Picture</label>
                            <input type="file" name="profile_pic" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label>Upload Resume (PDF)</label>
                            <input type="file" name="resume" accept="application/pdf">
                            <?php if(!empty($user_data['resume_url'])): ?>
                                <p class="file-link">Current Resume: <a href="<?php echo htmlspecialchars($user_data['resume_url']); ?>" target="_blank">View PDF</a></p>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="save-btn">Save Changes</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
