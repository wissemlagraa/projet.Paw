<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Records - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>📝 Attendance Records</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="students.php">Students</a>
                <a href="sessions.php">Sessions</a>
                <a href="attendance.php" class="active">Attendance</a>
                <a href="reports.php">Reports</a>
            </nav>
        </header>

        <main>
            <div class="page-header">
                <h2>Mark Attendance</h2>
                <div class="session-selector">
                    <label for="session-select">Select Session:</label>
                    <select id="session-select">
                        <option value="">-- Select a session --</option>
                    </select>
                </div>
            </div>

            <div id="attendance-section" style="display: none;">
                <div class="attendance-controls">
                    <button class="btn btn-primary" id="mark-all-present">Mark All Present</button>
                    <button class="btn btn-secondary" id="mark-all-absent">Mark All Absent</button>
                    <button class="btn btn-success" id="save-attendance">Save Attendance</button>
                </div>

                <div class="table-container">
                    <table id="attendance-table">
                        <thead>
                            <tr>
                                <th>Student ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Participated</th>
                            </tr>
                        </thead>
                        <tbody id="attendance-tbody">
                            <!-- Attendance records will be loaded here -->
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="no-session-message" class="info-message">
                Please select a session to mark attendance.
            </div>
        </main>
    </div>

    <script src="js/script.js"></script>
    <script>
        let currentSessionId = null;
        let students = [];
        let attendanceRecords = {};

        $(document).ready(function() {
            loadSessions();

            $('#session-select').change(function() {
                const sessionId = $(this).val();
                if (sessionId) {
                    currentSessionId = sessionId;
                    loadAttendanceForSession(sessionId);
                } else {
                    $('#attendance-section').hide();
                    $('#no-session-message').show();
                }
            });

            $('#mark-all-present').click(function() {
                $('.attendance-status').val('present');
            });

            $('#mark-all-absent').click(function() {
                $('.attendance-status').val('absent');
            });

            $('#save-attendance').click(function() {
                saveAttendance();
            });
        });

        function loadSessions() {
            $.get('api/sessions.php', function(sessions) {
                let html = '<option value="">-- Select a session --</option>';
                sessions.forEach(session => {
                    const date = new Date(session.date);
                    html += `<option value="${session.id}">Session ${session.id} - ${date.toLocaleDateString()} (Group ${session.group_id}) - ${session.status}</option>`;
                });
                $('#session-select').html(html);
            });
        }

        function loadAttendanceForSession(sessionId) {
            $.get('api/sessions.php?id=' + sessionId, function(session) {
                $.get('api/get_students_by_group.php?group_id=' + session.group_id, function(groupStudents) {
                    students = groupStudents;
                    $.get('api/attendance.php?session_id=' + sessionId, function(records) {
                        attendanceRecords = {};
                        records.forEach(record => {
                            attendanceRecords[record.student_id] = record;
                        });
                        displayAttendanceTable();
                    });
                });
            });
        }

        function displayAttendanceTable() {
            let html = '';
            students.forEach(student => {
                const record = attendanceRecords[student.id];
                const status = record ? record.status : 'present';
                const participated = record ? record.participated : false;
                
                html += `
                    <tr>
                        <td>${student.student_id}</td>
                        <td>${student.last_name}, ${student.first_name}</td>
                        <td>${student.email}</td>
                        <td>
                            <select class="attendance-status" data-student-id="${student.id}">
                                <option value="present" ${status === 'present' ? 'selected' : ''}>Present</option>
                                <option value="absent" ${status === 'absent' ? 'selected' : ''}>Absent</option>
                            </select>
                        </td>
                        <td>
                            <input type="checkbox" class="attendance-participated" data-student-id="${student.id}" ${participated ? 'checked' : ''}>
                        </td>
                    </tr>
                `;
            });
            $('#attendance-tbody').html(html || '<tr><td colspan="5">No students found for this group</td></tr>');
            $('#attendance-section').show();
            $('#no-session-message').hide();
        }

        function saveAttendance() {
            if (!currentSessionId) {
                alert('Please select a session first');
                return;
            }

            const records = [];
            $('.attendance-status').each(function() {
                const studentId = $(this).data('student-id');
                const status = $(this).val();
                const participated = $(`.attendance-participated[data-student-id="${studentId}"]`).is(':checked');
                
                records.push({
                    session_id: parseInt(currentSessionId),
                    student_id: studentId,
                    status: status,
                    participated: participated
                });
            });

            let saved = 0;
            let errors = 0;

            records.forEach(record => {
                $.ajax({
                    url: 'api/attendance.php',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify(record),
                    success: function(response) {
                        if (response.success) {
                            saved++;
                        } else {
                            errors++;
                        }
                        if (saved + errors === records.length) {
                            if (errors === 0) {
                                alert('Attendance saved successfully!');
                                loadAttendanceForSession(currentSessionId);
                            } else {
                                alert(`Saved ${saved} records, ${errors} errors occurred`);
                            }
                        }
                    },
                    error: function() {
                        errors++;
                        if (saved + errors === records.length) {
                            alert(`Saved ${saved} records, ${errors} errors occurred`);
                        }
                    }
                });
            });
        }
    </script>
</body>
</html>

