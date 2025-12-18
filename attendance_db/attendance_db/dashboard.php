<?php
session_start();
include 'config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Fetch user's full name
$name_sql = "SELECT full_name FROM users WHERE id = ?";
$name_stmt = $conn->prepare($name_sql);
$name_stmt->bind_param("i", $user_id);
$name_stmt->execute();
$name_result = $name_stmt->get_result();
$full_name = $name_result->num_rows > 0 ? $name_result->fetch_assoc()['full_name'] : 'User';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Attendance Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
        }
        h1 {
            color: navy;
            font-size: 24px;
            margin-bottom: 10px;
        }
        h2 {
            color: #333;
            font-size: 20px;
            margin-top: 20px;
        }
        a {
            color: #007bff;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        a:hover {
            text-decoration: underline;
        }
        select, input[type="date"], input[type="submit"] {
            padding: 8px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
        }
        select {
            width: 200px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        form {
            margin-bottom: 20px;
        }
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px 0;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #e9ecef;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        p {
            font-size: 14px;
            margin: 10px 0;
        }
        .warning {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<?php
echo "<h1>Welcome, " . ($role == 'teacher' ? 'Teacher' : htmlspecialchars($full_name)) . "</h1>";
echo "<a href='logout.php'>Logout</a><br><br>";

if ($role == 'teacher') {
    // Fetch all courses for the teacher
    $sql = "SELECT * FROM courses WHERE teacher_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Display course selection dropdown
    echo "<form method='post' action='dashboard.php'>";
    echo "<label for='course_id'>Select Course:</label>";
    echo "<select name='course_id' id='course_id' required>";
    echo "<option value=''>-- Select a Course --</option>";
    while ($course = $result->fetch_assoc()) {
        $selected = (isset($_POST['course_id']) && $_POST['course_id'] == $course['id']) ? 'selected' : '';
        echo "<option value='" . $course['id'] . "' $selected>" . htmlspecialchars($course['course_name']) . "</option>";
    }
    echo "</select>";
    echo "<input type='submit' value='Show Students'>";
    echo "</form>";

    // If a course is selected, show enrolled students
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['course_id'])) {
        $course_id = $_POST['course_id'];

        // Fetch course name for display
        $course_sql = "SELECT course_name FROM courses WHERE id = ? AND teacher_id = ?";
        $course_stmt = $conn->prepare($course_sql);
        $course_stmt->bind_param("ii", $course_id, $user_id);
        $course_stmt->execute();
        $course_result = $course_stmt->get_result();
        $course = $course_result->fetch_assoc();

        if ($course) {
            echo "<h2>Mark Attendance for: " . htmlspecialchars($course['course_name']) . "</h2>";
            echo "<form method='post' action='mark_attendance.php'>";
            echo "<input type='hidden' name='course_id' value='" . $course_id . "'>";
            echo "Date: <input type='date' name='date' required><br>";

            // List enrolled students
            $enroll_sql = "SELECT u.id, u.full_name FROM enrollments e JOIN users u ON e.student_id = u.id WHERE e.course_id = ?";
            $enroll_stmt = $conn->prepare($enroll_sql);
            $enroll_stmt->bind_param("i", $course_id);
            $enroll_stmt->execute();
            $enroll_result = $enroll_stmt->get_result();

            if ($enroll_result->num_rows > 0) {
                while ($student = $enroll_result->fetch_assoc()) {
                    echo $student['full_name'] . ": <select name='status[" . $student['id'] . "]'>";
                    echo "<option value='present'>Present</option><option value='absent'>Absent</option></select><br>";
                }
                echo "<input type='submit' value='Mark Attendance'>";
            } else {
                echo "<p>No students enrolled in this course.</p>";
            }
            echo "</form>";
        } else {
            echo "<p>Invalid course selected.</p>";
        }
    }
} else {
    // Student: View attendance
    $sql = "SELECT c.course_name, a.date, a.status FROM attendance a JOIN courses c ON a.course_id = c.id WHERE a.student_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    echo "<h2>Your Attendance Records</h2>";
    echo "<table><tr><th>Course</th><th>Date</th><th>Status</th></tr>";
    $total_classes = 0;
    $present = 0;

    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>" . htmlspecialchars($row['course_name']) . "</td><td>" . $row['date'] . "</td><td>" . $row['status'] . "</td></tr>";
        $total_classes++;
        if ($row['status'] == 'present') $present++;
    }
    echo "</table>";

    if ($total_classes > 0) {
        $percentage = ($present / $total_classes) * 100;
        echo "<p>Attendance Percentage: " . round($percentage, 2) . "%</p>";
        if ($percentage < 75) {
            echo "<p class='warning'>Warning: Attendance below 75% - You may be ineligible for exams.</p>";
        }
    } else {
        echo "<p>No attendance records found.</p>";
    }
}

$conn->close();
?>
</body>
</html>