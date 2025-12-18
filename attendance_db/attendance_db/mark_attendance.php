<?php
session_start();
include 'config.php';
if ($_SESSION['role'] != 'teacher') {
    header("Location: dashboard.php");
    exit();
}

$course_id = $_POST['course_id'];
$date = $_POST['date'];
$statuses = $_POST['status'];

foreach ($statuses as $student_id => $status) {
    // Check if already marked for this date
    $check_sql = "SELECT * FROM attendance WHERE student_id = ? AND course_id = ? AND date = ?";
    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("iis", $student_id, $course_id, $date);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {
        $sql = "INSERT INTO attendance (student_id, course_id, date, status) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $student_id, $course_id, $date, $status);
        $stmt->execute();
    }
}

header("Location: dashboard.php");
?>