Student Management System (PHP & MySQL)
 A simple Student Management System developed in PHP with MySQL.
This project allows an administrator to manage students (add, edit, delete).

Features

 User Authentication (Login system)

 Role-based access (Admin)

 Display students list

 Add new student

 Edit student information

 Delete student

 Logout system

 Simple and clean UI with CSS

 Technologies Used:

     PHP
     MySQL
     HTML
     CSS
     XAMPP

Project Structure :
│── index.html          # Login page interface
│── login.php           # Login verification
│── admin.php           # Admin dashboard (students list)
│── add_student.php     # Add new student
│── student.php         # student page (read & modify)
│── delete_student.php  # Delete student
│── DB.php              # Database connection
│── style.css           # Main styling
│── admin.css           # Admin page styling

Database Setup:
1)Open phpMyAdmin
2)Create a new database (example: student_management)
3)Create the following tables:
 users table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(17),
    date_birth DATE,
    field VARCHAR(50),
    email VARCHAR(80) UNIQUE,
    password varchar(255)
);
users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','student') NOT NULL
);

Configuration :

Open DB.php and configure your database connection:

$host = "localhost";
$dbname = "student_management";
$username = "root";
$password = "";

Admin Access

To create an admin manually:

INSERT INTO users (username, email, password, role)
VALUES ('admin', 'admin@gmail.com', 'password', 'admin');
Author

AITDRISS NABIL
Computer Science Student
ENSAT 