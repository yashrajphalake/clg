# Student Portfolio Management System

A role-based web application for managing student portfolios, allowing students to showcase their work and recruiters (managers) to discover talent.

## Features

### 🎓 Student (The Builder)
- **Profile Management**: Update bio, upload profile picture, and add portfolio links.
- **Resume Upload**: Securely upload and manage PDF resumes.
- **Dashboard**: Centralized view of profile status.

### 🛠 Admin (The Controller)
- **User Management**: View all registered students.
- **Manager Access**: Create special "Manager" accounts for recruiters.
- **Oversight**: Download student resumes and visit portfolios.

### 💼 Manager (The Viewer)
- **Talent Pool**: Browse a clean gallery of student profiles.
- **Search**: Filter students by name or bio.
- **Access**: View portfolios and download resumes.

## Technology Stack
- **Backend**: PHP (Native, Session-based Auth)
- **Database**: MySQL
- **Frontend**: HTML5, CSS3 (Custom Responsive Design)

## Setup Instructions

### 1. Database Setup
1.  Open your MySQL client (e.g., phpMyAdmin).
2.  Create a database named `college_db` (if not exists).
3.  Import `clg/setup.sql` to create the required tables (`users`, `student_profiles`).

### 2. Admin Account
To create the initial Admin account, run the following SQL command in your database:
```sql
-- Password is 'bsc@2026'
INSERT INTO users (full_name, email, mobile_no, password, role) 
VALUES ('System Admin', 'bcs@clg.com', '0000000000', '$2y$10$YourHashedPasswordHere', 'admin');
```
*Note: You may need to generate a Bcrypt hash for the password if inserting manually.*

### 3. Running the Project
1.  Place the project folder in your server's root directory (e.g., `htdocs` for XAMPP).
2.  Start Apache and MySQL.
3.  Navigate to `http://localhost/department-web-main/clg/login.html`.

## File Structure
- `clg/`
  - `uploads/`: Stores user resumes and profile pictures.
  - `admin_dashboard.php`: Admin interface.
  - `manager_dashboard.php`: Recruiter interface.
  - `student_dashboard.php`: Student interface.
  - `login_backend.php` / `register_backend.php`: Auth logic.
  - `style.css`: Main stylesheet.
