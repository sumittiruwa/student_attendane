CREATE DATABASE attendance;

USE attendance;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    oauth_id VARCHAR(255),
    name VARCHAR(100),
    email VARCHAR(100),
    role ENUM('student','teacher','admin'),
    provider VARCHAR(50)
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    date DATE,
    status ENUM('Present','Absent'),
    FOREIGN KEY (student_id) REFERENCES users(id)
);