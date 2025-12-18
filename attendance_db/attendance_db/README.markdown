# Attendance Management System

## Project Overview
The Attendance Management System is a web-based application built using PHP and MySQL to automate attendance tracking for educational institutions. It allows teachers to mark attendance for courses and students to view their attendance records, including percentage calculations and low-attendance warnings (below 75%). The system features secure user authentication, role-based dashboards, and a modular file structure, ensuring scalability and ease of maintenance.

## Features
- **Secure Authentication**: Role-based login for teachers and students with hashed passwords.
- **Teacher Dashboard**: Select courses, view enrolled students, and mark attendance (present/absent).
- **Student Dashboard**: View attendance records, percentages, and low-attendance warnings.
- **Database Management**: MySQL database (`attendance_db`) with tables for users, courses, enrollments, and attendance.
- **Data Integrity**: Prevents duplicate attendance entries and uses prepared statements to avoid SQL injection.
- **Setup Scripts**: Automate student and course creation for testing or initialization.

## Technologies Used
- **Backend**: PHP 7+ (with MySQLi for database interactions)
- **Database**: MySQL (database: `attendance_db`)
- **Frontend**: HTML, CSS (inline styling for simplicity)
- **Server**: Apache (via XAMPP/WAMP for local development)
- **Browser**: Chrome, Firefox, or any modern browser

## Project Structure
The project is organized in the `attendance_management_system/` directory with the following files:
- `config.php`: Configures MySQL database connection (server, username, password, database name).
- `login.php`: Handles user authentication, verifies credentials, and sets session variables.
- `dashboard.php`: Role-based dashboard for teachers (mark attendance) and students (view records).
- `mark_attendance.php`: Processes attendance submissions, ensuring no duplicates.
- `add_students.php`: Populates `users` table with student accounts and enrolls them in a course.
- `add_courses.php`: Adds courses to `courses` table and enrolls all students.
- `logout.php`: Destroys user session and redirects to login page.
- `generate_password.php`: Utility script to generate hashed passwords for setup.

## Prerequisites
- **XAMPP/WAMP**: Local server with Apache and MySQL.
- **PHP**: Version 7 or higher.
- **MySQL**: Configured with `attendance_db` database.
- **Browser**: Chrome or Firefox for testing.

## Setup Instructions
1. **Install XAMPP/WAMP**: Download and install XAMPP/WAMP to set up a local Apache and MySQL server.
2. **Create Database**:
   - Open phpMyAdmin (e.g., `http://localhost/phpmyadmin`).
   - Create a database named `attendance_db`.
   - Import the following SQL to create tables:
     ```sql
     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         username VARCHAR(50) UNIQUE,
         password VARCHAR(255),
         role ENUM('teacher', 'student'),
         full_name VARCHAR(100)
     );

     CREATE TABLE courses (
         id INT AUTO_INCREMENT PRIMARY KEY,
         course_name VARCHAR(100),
         teacher_id INT,
         FOREIGN KEY (teacher_id) REFERENCES users(id)
     );

     CREATE TABLE enrollments (
         id INT AUTO_INCREMENT PRIMARY KEY,
         student_id INT,
         course_id INT,
         FOREIGN KEY (student_id) REFERENCES users(id),
         FOREIGN KEY (course_id) REFERENCES courses(id)
     );

     CREATE TABLE attendance (
         id INT AUTO_INCREMENT PRIMARY KEY,
         student_id INT,
         course_id INT,
         date DATE,
         status ENUM('present', 'absent'),
         FOREIGN KEY (student_id) REFERENCES users(id),
         FOREIGN KEY (course_id) REFERENCES courses(id)
     );
     ```
3. **Configure Database**:
   - Update `config.php` with your MySQL credentials (default: `root`, no password, `localhost`).
4. **Copy Files**: Place all project files in the `htdocs/attendance_management_system/` directory of XAMPP/WAMP.
5. **Populate Data**:
   - Run `generate_password.php` to get a hashed password for setup.
   - Run `add_students.php` to add sample students (username: `student1` to `student10`, password: `pass123`).
   - Run `add_courses.php` to add sample courses and enroll students.
6. **Start Server**: Launch Apache and MySQL via XAMPP/WAMP control panel.
7. **Access System**: Open `http://localhost/attendance_management_system/login.php` in a browser.

## Usage
- **Teacher Login**: Use credentials (e.g., username: `teacher1`, password: `pass123`).
  - Select a course, choose a date, mark students as present/absent, and submit.
- **Student Login**: Use credentials (e.g., username: `student1`, password: `pass123`).
  - View attendance records, percentages, and warnings if below 75%.
- **Logout**: Click the logout link to end the session securely.

## Testing
- **Test Cases**:
  - Login with valid/invalid credentials.
  - Mark attendance as a teacher and verify records.
  - Check student dashboard for accurate percentage and warnings.
  - Attempt duplicate attendance marking (should be blocked).
- **Tools**: Browser console, phpMyAdmin for database verification.

## Limitations
- Basic UI with inline CSS (no advanced styling or responsiveness).
- No admin panel for managing users or courses.
- No reporting/export features (e.g., PDF or Excel).
- Localhost setup (no HTTPS or cloud deployment).

## Future Enhancements
- Add responsive design for mobile access.
- Implement an admin panel for user/course management.
- Introduce attendance reports (PDF/Excel export).
- Add email notifications for low attendance.
- Deploy on a cloud server with HTTPS for production use.

## Notes
- Ensure MySQL server is running before accessing the system.
- Use `generate_password.php` to create hashed passwords for new users.
- Modify `add_students.php` and `add_courses.php` for custom data.

## License
This project is for educational purposes and not licensed for commercial use.