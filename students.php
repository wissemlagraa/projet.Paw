<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Management - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>👥 Students Management</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="students.php" class="active">Students</a>
                <a href="sessions.php">Sessions</a>
                <a href="attendance.php">Attendance</a>
                <a href="reports.php">Reports</a>
            </nav>
        </header>

        <main>
            <div class="page-header">
                <h2>Manage Students</h2>
                <button class="btn btn-primary" id="add-student-btn">+ Add Student</button>
            </div>

            <div class="table-container">
                <table id="students-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Student ID</th>
                            <th>Last Name</th>
                            <th>First Name</th>
                            <th>Email</th>
                            <th>Group ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="students-tbody">
                        <!-- Students will be loaded here -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Student Modal -->
    <div id="student-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modal-title">Add Student</h2>
            <form id="student-form">
                <input type="hidden" id="student-id">
                <div class="form-group">
                    <label for="student-student-id">Student ID:</label>
                    <input type="text" id="student-student-id" required>
                </div>
                <div class="form-group">
                    <label for="student-last-name">Last Name:</label>
                    <input type="text" id="student-last-name" required>
                </div>
                <div class="form-group">
                    <label for="student-first-name">First Name:</label>
                    <input type="text" id="student-first-name" required>
                </div>
                <div class="form-group">
                    <label for="student-email">Email:</label>
                    <input type="email" id="student-email" required>
                </div>
                <div class="form-group">
                    <label for="student-group-id">Group ID:</label>
                    <input type="number" id="student-group-id" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="save-student-btn">💾 Save Student</button>
                    <button type="button" class="btn btn-secondary" id="cancel-student-btn">❌ Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        $(document).ready(function() {
            loadStudents();

            $('#add-student-btn').click(function() {
                openStudentModal();
            });

            $('#cancel-student-btn, .close').click(function() {
                closeStudentModal();
            });

            $('#student-form').submit(function(e) {
                e.preventDefault();
                saveStudent();
            });

            $(window).click(function(e) {
                if ($(e.target).hasClass('modal')) {
                    closeStudentModal();
                }
            });
        });

        function loadStudents() {
            $.get('api/students.php', function(students) {
                let html = '';
                students.forEach(student => {
                    html += `
                        <tr>
                            <td>${student.id}</td>
                            <td>${student.student_id}</td>
                            <td>${student.last_name}</td>
                            <td>${student.first_name}</td>
                            <td>${student.email}</td>
                            <td>${student.group_id || '-'}</td>
                            <td>
                                <button class="btn btn-small btn-primary" onclick="editStudent(${student.id})">Edit</button>
                                <button class="btn btn-small btn-danger" onclick="deleteStudent(${student.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });
                $('#students-tbody').html(html || '<tr><td colspan="7">No students found</td></tr>');
            });
        }

        function openStudentModal(student = null) {
            if (student) {
                $('#modal-title').text('Edit Student');
                $('#student-id').val(student.id);
                $('#student-student-id').val(student.student_id);
                $('#student-last-name').val(student.last_name);
                $('#student-first-name').val(student.first_name);
                $('#student-email').val(student.email);
                $('#student-group-id').val(student.group_id);
            } else {
                $('#modal-title').text('Add Student');
                $('#student-form')[0].reset();
                $('#student-id').val('');
            }
            $('#student-modal').show();
        }

        function closeStudentModal() {
            $('#student-modal').hide();
        }

        function saveStudent() {
            const studentData = {
                student_id: $('#student-student-id').val(),
                last_name: $('#student-last-name').val(),
                first_name: $('#student-first-name').val(),
                email: $('#student-email').val(),
                group_id: $('#student-group-id').val()
            };

            const id = $('#student-id').val();
            const url = 'api/students.php';
            const method = id ? 'PUT' : 'POST';

            if (id) {
                studentData.id = id;
            }

            $.ajax({
                url: url,
                method: method,
                contentType: 'application/json',
                data: JSON.stringify(studentData),
                success: function(response) {
                    if (response.success) {
                        closeStudentModal();
                        loadStudents();
                    } else {
                        alert('Error: ' + (response.error || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('Error saving student');
                }
            });
        }

        function editStudent(id) {
            $.get('api/students.php?id=' + id, function(student) {
                openStudentModal(student);
            });
        }

        function deleteStudent(id) {
            if (confirm('Are you sure you want to delete this student?')) {
                $.ajax({
                    url: 'api/students.php?id=' + id,
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            loadStudents();
                        } else {
                            alert('Error deleting student');
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>

