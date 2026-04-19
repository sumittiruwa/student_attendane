🎓 Student Attendance System

A web-based attendance management system built using PHP, MySQL, Docker, and Google OAuth authentication. It allows teachers to mark attendance, students to view records, and admins to manage and analyze attendance data with dashboard analytics.

🔐 OAuth (Google Login)

Secure login system using Google OAuth 2.0 for authentication. Users can sign in with Google account without manual registration, and session-based access control is implemented.

🐳 Docker Setup

The project is containerized using Docker & Docker Compose, with separate services for PHP Apache server and MySQL database, ensuring easy deployment and environment consistency.

🗄️ Database (MySQL)

MySQL is used to store users and attendance records with relational structure including:

Users table (students, teachers, admin)
Attendance records with date-wise tracking
📊 Features
Google OAuth Login
Role-based access (Student / Teacher / Admin)
Attendance marking system
Attendance history view
Admin dashboard with analytics
Docker-based deployment
⚙️ Tech Stack

Frontend: HTML, CSS, JavaScript
Backend: PHP
Database: MySQL
Authentication: Google OAuth 2.0