-- Student Management System — run this in phpMyAdmin

CREATE DATABASE IF NOT EXISTS student_mgmt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_mgmt;

CREATE TABLE IF NOT EXISTS admins (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS students (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    student_id   VARCHAR(20)  UNIQUE NOT NULL,
    name         VARCHAR(100) NOT NULL,
    email        VARCHAR(100) UNIQUE NOT NULL,
    course       VARCHAR(100),
    department   VARCHAR(100),
    photo        VARCHAR(255) DEFAULT NULL,
    enrolled_at  DATE,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- After running this, visit http://localhost/student-mgmt/seed.php once to create the admin account.
