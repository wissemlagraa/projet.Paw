<?php
header('Content-Type: application/json');
require_once '../config.php';

$conn = getDBConnection();

if (isset($_GET['group_id'])) {
    $group_id = intval($_GET['group_id']);
    $stmt = $conn->prepare("SELECT * FROM students WHERE group_id = ? ORDER BY last_name, first_name");
    $stmt->bind_param("i", $group_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = [];
    while($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
    echo json_encode($students);
} else {
    echo json_encode([]);
}

closeDBConnection($conn);
?>

