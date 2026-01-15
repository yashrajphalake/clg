CREATE DATABASE IF NOT EXISTS college_db;
USE college_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    mobile_no VARCHAR(15) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student', 'manager') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS student_profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    bio TEXT,
    profile_pic VARCHAR(255),
    resume_url VARCHAR(255),
    portfolio_link VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Default Admin User (Password: admin123)
-- Hash generated for 'admin123' might vary, but for setup scripts without PHP, we often insert a known hash or rely on a registration script.
-- For this setup, we will just create the structure. Ideally, one should register as admin or we insert a sample.
-- INSERT INTO users (full_name, mobile_no, password, role) VALUES ('System Admin', '0000000000', '$2y$10$YourHashedPasswordHere', 'admin');
