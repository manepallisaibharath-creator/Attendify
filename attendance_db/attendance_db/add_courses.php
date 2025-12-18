<?php
include 'config.php'; // Include database connection

// Configuration
$teacher_id = 1; // Teacher ID (e.g., teacher1)
$courses = [
    ["course_name" => "PHP 102"],
    ["course_name" => "USML 103"],
    ["course_name" => "SML 104"],
    ["course_name" => "CLOUD COMPUTING 105"],
    ["course_name" => "WEB PROGRAMMING 106"],
    ["course_name" => "SOFTWARE TESTING 107"]
];

// Get student IDs (student1 to student10)
$student_sql = "SELECT id FROM users WHERE role = 'student'";
$student_result = $conn->query($student_sql);
$student_ids = [];
while ($row = $student_result->fetch_assoc()) {
    $student_ids[] = $row['id'];
}

// Add courses to courses table and enroll students
foreach ($courses as $course) {
    // Check if course already exists
    $check_sql = "SELECT id FROM courses WHERE course_name = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("s", $course['course_name']);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {
        // Insert course
        $insert_course_sql = "INSERT INTO courses (course_name, teacher_id) VALUES (?, ?)";
        $insert_course_stmt = $conn->prepare($insert_course_sql);
        $insert_course_stmt->bind_param("si", $course['course_name'], $teacher_id);
        
        if ($insert_course_stmt->execute()) {
            $course_id = $conn->insert_id; // Get the ID of the newly inserted course
            echo "Added course: " . $course['course_name'] . "<br>";

            // Enroll all students in the course
            foreach ($student_ids as $student_id) {
                $enroll_sql = "INSERT INTO enrollments (student_id, course_id) VALUES (?, ?)";
                $enroll_stmt = $conn->prepare($enroll_sql);
                $enroll_stmt->bind_param("ii", $student_id, $course_id);
                
                if ($enroll_stmt->execute()) {
                    echo "Enrolled student ID $student_id in course ID $course_id<br>";
                } else {
                    echo "Error enrolling student ID $student_id in course ID $course_id: " . $conn->error . "<br>";
                }
            }
        } else {
            echo "Error adding course " . $course['course_name'] . ": " . $conn->error . "<br>";
        }
    } else {
        echo "Course " . $course['course_name'] . " already exists, skipping.<br>";
    }
}

$conn->close();
?>