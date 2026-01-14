# E-Learning Platform

A complete online learning management system built with PHP and MySQL.

## Features

### For Students
- Browse and search courses by category
- Enroll in free or paid courses
- Watch video lectures with progress tracking
- Mark videos as complete
- Earn certificates upon course completion
- View and download certificates
- Profile management with photo upload
- Message teachers

### For Teachers/Lecturers
- Create and manage courses
- Upload video lectures
- Set course pricing (free or paid)
- Track student enrollments and progress
- Issue certificates to students
- View earnings
- Profile management with photo upload
- CV upload required during registration
- Account requires admin approval

### For Administrators
- Approve/reject teacher registrations
- View teacher CVs
- Manage all users (students, teachers)
- Manage courses and categories
- View payment reports
- System notifications

## Requirements

- PHP 8.0+
- MySQL 5.7+
- Apache with mod_rewrite
- XAMPP (recommended for local development)

## Installation

1. Clone or download to your web server directory:
   ```
   C:\xampp\htdocs\elearning
   ```

2. Create the database by importing the schema:
   ```sql
   source database/schema.sql
   ```
   Or import via phpMyAdmin.

3. Configure database connection in `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   define('DB_NAME', 'elearning_db');
   ```

4. Ensure upload directories exist and are writable:
   - `uploads/thumbnails/`
   - `uploads/videos/`
   - `uploads/profiles/`
   - `uploads/cv/`
   - `uploads/certificates/`

5. Access the application at:
   ```
   http://localhost/elearning
   ```

## Default Admin Login

- Email: `admin@elearning.com`
- Password: `admin123`

## Directory Structure

```
elearning/
├── admin/              # Admin panel pages
├── ajax/               # AJAX endpoints
├── assets/
│   ├── css/           # Stylesheets
│   └── js/            # JavaScript files
├── classes/           # PHP classes
│   ├── Certificate.php
│   ├── Course.php
│   ├── Enrollment.php
│   ├── Message.php
│   ├── Notification.php
│   ├── Payment.php
│   ├── Rating.php
│   ├── User.php
│   └── Video.php
├── config/
│   ├── config.php     # App configuration
│   └── database.php   # Database connection
├── database/
│   └── schema.sql     # Database schema
├── includes/
│   ├── header.php     # Common header
│   └── footer.php     # Common footer
├── student/           # Student dashboard pages
├── teacher/           # Teacher dashboard pages
├── uploads/           # User uploads
├── course.php         # Course detail page
├── courses.php        # Course listing page
├── index.php          # Homepage
├── login.php          # Login page
├── logout.php         # Logout handler
└── register.php       # Registration page
```

## User Roles

| Role | Description |
|------|-------------|
| Student | Can browse, enroll, and complete courses |
| Teacher | Can create courses, requires admin approval |
| Admin | Full system access |

## Key Workflows

### Teacher Registration
1. Teacher registers with CV upload
2. Admin reviews application in "Pending Teachers"
3. Admin approves or rejects
4. Teacher can login after approval

### Course Creation
1. Teacher creates course with details
2. Sets status to "Published" to make visible
3. Uploads video lectures
4. Students can enroll

### Certificate Issuance
1. Student completes all videos in course
2. Teacher can manually issue certificate
3. Or certificate auto-generates on completion
4. Student can view/print certificate

## Technologies Used

- PHP 8.0
- MySQL
- Bootstrap 5
- Bootstrap Icons
- Vanilla JavaScript

## License

This project is for educational purposes.
