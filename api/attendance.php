<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch($method) {
    case 'GET':
        if (isset($_GET['session_id'])) {
            // Get attendance records for a session
            $session_id = intval($_GET['session_id']);
            $stmt = $conn->prepare("
                SELECT ar.*, s.student_id, s.last_name, s.first_name, s.email 
                FROM attendance_records ar 
                JOIN students s ON ar.student_id = s.id 
                WHERE ar.session_id = ?
                ORDER BY s.last_name, s.first_name
            ");
            $stmt->bind_param("i", $session_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $records = [];
            while($row = $result->fetch_assoc()) {
                $records[] = $row;
            }
            echo json_encode($records);
        } else {
            // Get all attendance records
            $result = $conn->query("
                SELECT ar.*, s.student_id, s.last_name, s.first_name, asess.date, asess.course_id 
                FROM attendance_records ar 
                JOIN students s ON ar.student_id = s.id 
                JOIN attendance_sessions asess ON ar.session_id = asess.id 
                ORDER BY asess.date DESC, s.last_name
            ");
            $records = [];
            while($row = $result->fetch_assoc()) {
                $records[] = $row;
            }
            echo json_encode($records);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $session_id = intval($data['session_id']);
        $student_id = intval($data['student_id']);
        $status = $data['status'];
        $participated = isset($data['participated']) ? (int)$data['participated'] : 0;
        
        $stmt = $conn->prepare("INSERT INTO attendance_records (session_id, student_id, status, participated) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE status=?, participated=?");
        $stmt->bind_param("iisisi", $session_id, $student_id, $status, $participated, $status, $participated);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $status = $data['status'];
        $participated = isset($data['participated']) ? (int)$data['participated'] : 0;
        
        $stmt = $conn->prepare("UPDATE attendance_records SET status=?, participated=? WHERE id=?");
        $stmt->bind_param("sii", $status, $participated, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'DELETE':
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM attendance_records WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
}

closeDBConnection($conn);
?>

