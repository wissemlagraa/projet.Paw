<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single session
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM attendance_sessions WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $session = $result->fetch_assoc();
            echo json_encode($session);
        } else {
            // Get all sessions
            $result = $conn->query("SELECT * FROM attendance_sessions ORDER BY date DESC, created_at DESC");
            $sessions = [];
            while($row = $result->fetch_assoc()) {
                $sessions[] = $row;
            }
            echo json_encode($sessions);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $course_id = intval($data['course_id']);
        $group_id = intval($data['group_id']);
        $date = $data['date'];
        $opened_by = intval($data['opened_by']);
        $status = $data['status'] ?? 'open';
        
        $stmt = $conn->prepare("INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iisis", $course_id, $group_id, $date, $opened_by, $status);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $course_id = intval($data['course_id']);
        $group_id = intval($data['group_id']);
        $date = $data['date'];
        $opened_by = intval($data['opened_by']);
        $status = $data['status'];
        
        $stmt = $conn->prepare("UPDATE attendance_sessions SET course_id=?, group_id=?, date=?, opened_by=?, status=? WHERE id=?");
        $stmt->bind_param("iisisi", $course_id, $group_id, $date, $opened_by, $status, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'DELETE':
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM attendance_sessions WHERE id = ?");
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

