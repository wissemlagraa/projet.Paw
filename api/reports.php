<?php
header('Content-Type: application/json');
require_once '../config.php';

$conn = getDBConnection();

// Get overall statistics
$stats = [];

// Total counts
$result = $conn->query("SELECT COUNT(*) as total FROM students");
$stats['total_students'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM attendance_sessions");
$stats['total_sessions'] = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM attendance_records");
$stats['total_records'] = $result->fetch_assoc()['total'];

// Attendance rate
$result = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_count
    FROM attendance_records");
$attendance_data = $result->fetch_assoc();
$stats['attendance_rate'] = $attendance_data['total'] > 0 
    ? round(($attendance_data['present_count'] / $attendance_data['total']) * 100, 2) 
    : 0;

// Participation rate
$result = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN participated = 1 THEN 1 ELSE 0 END) as participated_count
    FROM attendance_records");
$participation_data = $result->fetch_assoc();
$stats['participation_rate'] = $participation_data['total'] > 0 
    ? round(($participation_data['participated_count'] / $participation_data['total']) * 100, 2) 
    : 0;

// Students with most absences
$result = $conn->query("
    SELECT s.id, s.student_id, s.last_name, s.first_name, 
           COUNT(*) as absences
    FROM attendance_records ar
    JOIN students s ON ar.student_id = s.id
    WHERE ar.status = 'absent'
    GROUP BY s.id, s.student_id, s.last_name, s.first_name
    ORDER BY absences DESC
    LIMIT 10
");
$stats['most_absences'] = [];
while($row = $result->fetch_assoc()) {
    $stats['most_absences'][] = $row;
}

// Students with best attendance
$result = $conn->query("
    SELECT s.id, s.student_id, s.last_name, s.first_name,
           COUNT(*) as total_records,
           SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
           ROUND((SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as attendance_percentage
    FROM attendance_records ar
    JOIN students s ON ar.student_id = s.id
    GROUP BY s.id, s.student_id, s.last_name, s.first_name
    HAVING total_records > 0
    ORDER BY attendance_percentage DESC, present_count DESC
    LIMIT 10
");
$stats['best_attendance'] = [];
while($row = $result->fetch_assoc()) {
    $stats['best_attendance'][] = $row;
}

// Attendance by group
$result = $conn->query("
    SELECT s.group_id,
           COUNT(DISTINCT s.id) as students_count,
           COUNT(ar.id) as total_records,
           SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
           ROUND((SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) / COUNT(ar.id)) * 100, 2) as attendance_rate
    FROM students s
    LEFT JOIN attendance_records ar ON s.id = ar.student_id
    WHERE s.group_id IS NOT NULL
    GROUP BY s.group_id
    ORDER BY s.group_id
");
$stats['by_group'] = [];
while($row = $result->fetch_assoc()) {
    $stats['by_group'][] = $row;
}

// Attendance by session
$result = $conn->query("
    SELECT asess.id, asess.date, asess.course_id, asess.group_id,
           COUNT(ar.id) as total_records,
           SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
           SUM(CASE WHEN ar.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
           ROUND((SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) / COUNT(ar.id)) * 100, 2) as attendance_rate
    FROM attendance_sessions asess
    LEFT JOIN attendance_records ar ON asess.id = ar.session_id
    GROUP BY asess.id, asess.date, asess.course_id, asess.group_id
    ORDER BY asess.date DESC
    LIMIT 20
");
$stats['by_session'] = [];
while($row = $result->fetch_assoc()) {
    $stats['by_session'][] = $row;
}

// Daily attendance trend (last 30 days)
$result = $conn->query("
    SELECT DATE(asess.date) as date,
           COUNT(DISTINCT asess.id) as sessions_count,
           COUNT(ar.id) as total_records,
           SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) as present_count,
           ROUND((SUM(CASE WHEN ar.status = 'present' THEN 1 ELSE 0 END) / COUNT(ar.id)) * 100, 2) as attendance_rate
    FROM attendance_sessions asess
    LEFT JOIN attendance_records ar ON asess.id = ar.session_id
    WHERE asess.date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY DATE(asess.date)
    ORDER BY date DESC
");
$stats['daily_trend'] = [];
while($row = $result->fetch_assoc()) {
    $stats['daily_trend'][] = $row;
}

// Students without any attendance records
$result = $conn->query("
    SELECT s.id, s.student_id, s.last_name, s.first_name, s.group_id
    FROM students s
    LEFT JOIN attendance_records ar ON s.id = ar.student_id
    WHERE ar.id IS NULL
    ORDER BY s.last_name, s.first_name
");
$stats['no_records'] = [];
while($row = $result->fetch_assoc()) {
    $stats['no_records'][] = $row;
}

closeDBConnection($conn);
echo json_encode($stats);
?>

