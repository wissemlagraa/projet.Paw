-- Attendance System Database Schema
CREATE DATABASE IF NOT EXISTS attendance_system;
USE attendance_system;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    group_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendance sessions table
CREATE TABLE IF NOT EXISTS attendance_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT,
    group_id INT,
    date DATE NOT NULL,
    opened_by INT,
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Attendance records table
CREATE TABLE IF NOT EXISTS attendance_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id INT NOT NULL,
    student_id INT NOT NULL,
    status ENUM('present', 'absent') NOT NULL,
    participated BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (session_id) REFERENCES attendance_sessions(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    UNIQUE KEY unique_session_student (session_id, student_id)
);

-- Insert sample data for testing
INSERT INTO students (student_id, last_name, first_name, email, group_id) VALUES
('101', 'Sara', 'Ahmed', 'ahmed.sara@example.com', 1),
('102', 'Ali', 'Yacine', 'yacine.ali@example.com', 1),
('103', 'Rania', 'Houcine', 'houcine.rania@example.com', 1);

-- Insert sample attendance sessions
INSERT INTO attendance_sessions (course_id, group_id, date, opened_by, status) VALUES
(1, 1, CURDATE(), 1, 'open'),
(1, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 1, 'closed'),
(1, 1, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 1, 'closed');

