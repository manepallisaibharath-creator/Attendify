<?php
include 'config.php'; // Include database connection

// Configuration
$password = "pass123"; // Common password for all students
$course_id = 1; // Course ID to enroll students in (e.g., Math 101)
$students = [
    ["username" => "student1", "full_name" => "John Doe"],
    ["username" => "student2", "full_name" => "Jane Smith"],
    ["username" => "student3", "full_name" => "Alice Johnson"],
    ["username" => "student4", "full_name" => "Bob Wilson"],
    ["username" => "student5", "full_name" => "Emma Brown"],
    ["username" => "student6", "full_name" => "Liam Davis"],
    ["username" => "student7", "full_name" => "Olivia Taylor"],
    ["username" => "student8", "full_name" => "Noah Martinez"],
    ["username" => "student9", "full_name" => "Sophia Anderson"],
    ["username" => "student10", "full_name" => "James Thomas"]
];

// Add students to users table and enroll them
foreach ($students as $student) {
    // Check if username already exists
    $check_sql = "SELECT id FROM users WHERE username = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $student['username']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {
        // Insert user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $role = "student";
        $insert_user_sql = "INSERT INTO users (username, password, role, full_name) VALUES (?, ?, ?, ?)";
        $insert_user_stmt = $conn->prepare($insert_user_sql);
        $insert_user_stmt->bind_param("ssss", $student['username'], $hashed_password, $role, $student['full_name']);
        
        if ($insert_user_stmt->execute()) {
            $student_id = $conn->insert_id; // Get the ID of the newly inserted student

            // Enroll student in the course
            $enroll_sql = "INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)";
            $enroll_stmt = $conn->prepare($enroll_sql);
            $enroll_stmt->bind_param("ii", $student_id, $course_id);
            
            if ($enroll_stmt->execute()) {
                echo "Added and enrolled " . $student['full_name'] . " (" . $student['username'] . ")<br>";
            } else {
                echo "Error enrolling " . $student['username'] . ": " . $conn->error . "<br>";
            }
        } else {
            echo "Error adding " . $student['username'] . ": " . $conn->error . "<br>";
        }
    } else {
        echo "Username " . $student['username'] . " already exists, skipping.<br>";
    }
}

$conn->close();
?>