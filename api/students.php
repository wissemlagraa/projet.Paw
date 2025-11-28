<?php
header('Content-Type: application/json');
require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getDBConnection();

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            // Get single student
            $id = intval($_GET['id']);
            $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $student = $result->fetch_assoc();
            echo json_encode($student);
        } else {
            // Get all students
            $result = $conn->query("SELECT * FROM students ORDER BY last_name, first_name");
            $students = [];
            while($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
            echo json_encode($students);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        $student_id = $data['student_id'];
        $last_name = $data['last_name'];
        $first_name = $data['first_name'];
        $email = $data['email'];
        $group_id = intval($data['group_id']);
        
        $stmt = $conn->prepare("INSERT INTO students (student_id, last_name, first_name, email, group_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $student_id, $last_name, $first_name, $email, $group_id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'id' => $conn->insert_id]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        $id = intval($data['id']);
        $student_id = $data['student_id'];
        $last_name = $data['last_name'];
        $first_name = $data['first_name'];
        $email = $data['email'];
        $group_id = intval($data['group_id']);
        
        $stmt = $conn->prepare("UPDATE students SET student_id=?, last_name=?, first_name=?, email=?, group_id=? WHERE id=?");
        $stmt->bind_param("ssssii", $student_id, $last_name, $first_name, $email, $group_id, $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => $stmt->error]);
        }
        break;
        
    case 'DELETE':
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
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

