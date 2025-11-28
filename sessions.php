<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sessions Management - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>📅 Sessions Management</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="students.php">Students</a>
                <a href="sessions.php" class="active">Sessions</a>
                <a href="attendance.php">Attendance</a>
                <a href="reports.php">Reports</a>
            </nav>
        </header>

        <main>
            <div class="page-header">
                <h2>Manage Attendance Sessions</h2>
                <button class="btn btn-primary" id="add-session-btn">+ Add Session</button>
            </div>

            <div class="table-container">
                <table id="sessions-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Course ID</th>
                            <th>Group ID</th>
                            <th>Date</th>
                            <th>Opened By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="sessions-tbody">
                        <!-- Sessions will be loaded here -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Session Modal -->
    <div id="session-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2 id="modal-title">Add Session</h2>
            <form id="session-form">
                <input type="hidden" id="session-id">
                <div class="form-group">
                    <label for="session-course-id">Course ID:</label>
                    <input type="number" id="session-course-id" required>
                </div>
                <div class="form-group">
                    <label for="session-group-id">Group ID:</label>
                    <input type="number" id="session-group-id" required>
                </div>
                <div class="form-group">
                    <label for="session-date">Date:</label>
                    <input type="date" id="session-date" required>
                </div>
                <div class="form-group">
                    <label for="session-opened-by">Opened By:</label>
                    <input type="number" id="session-opened-by" required>
                </div>
                <div class="form-group">
                    <label for="session-status">Status:</label>
                    <select id="session-status" required>
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary" id="save-session-btn">💾 Save Session</button>
                    <button type="button" class="btn btn-secondary" id="cancel-session-btn">❌ Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
    <script>
        $(document).ready(function() {
            loadSessions();

            $('#add-session-btn').click(function() {
                openSessionModal();
            });

            $('#cancel-session-btn, .close').click(function() {
                closeSessionModal();
            });

            $('#session-form').submit(function(e) {
                e.preventDefault();
                saveSession();
            });

            $(window).click(function(e) {
                if ($(e.target).hasClass('modal')) {
                    closeSessionModal();
                }
            });
        });

        function loadSessions() {
            $.get('api/sessions.php', function(sessions) {
                let html = '';
                sessions.forEach(session => {
                    const date = new Date(session.date);
                    html += `
                        <tr>
                            <td>${session.id}</td>
                            <td>${session.course_id}</td>
                            <td>${session.group_id}</td>
                            <td>${date.toLocaleDateString()}</td>
                            <td>${session.opened_by}</td>
                            <td><span class="status-badge ${session.status}">${session.status}</span></td>
                            <td>
                                <button class="btn btn-small btn-primary" onclick="editSession(${session.id})">Edit</button>
                                <button class="btn btn-small btn-danger" onclick="deleteSession(${session.id})">Delete</button>
                            </td>
                        </tr>
                    `;
                });
                $('#sessions-tbody').html(html || '<tr><td colspan="7">No sessions found</td></tr>');
            });
        }

        function openSessionModal(session = null) {
            if (session) {
                $('#modal-title').text('Edit Session');
                $('#session-id').val(session.id);
                $('#session-course-id').val(session.course_id);
                $('#session-group-id').val(session.group_id);
                $('#session-date').val(session.date);
                $('#session-opened-by').val(session.opened_by);
                $('#session-status').val(session.status);
            } else {
                $('#modal-title').text('Add Session');
                $('#session-form')[0].reset();
                $('#session-id').val('');
                $('#session-date').val(new Date().toISOString().split('T')[0]);
            }
            $('#session-modal').show();
        }

        function closeSessionModal() {
            $('#session-modal').hide();
        }

        function saveSession() {
            const sessionData = {
                course_id: $('#session-course-id').val(),
                group_id: $('#session-group-id').val(),
                date: $('#session-date').val(),
                opened_by: $('#session-opened-by').val(),
                status: $('#session-status').val()
            };

            const id = $('#session-id').val();
            const method = id ? 'PUT' : 'POST';

            if (id) {
                sessionData.id = id;
            }

            $.ajax({
                url: 'api/sessions.php',
                method: method,
                contentType: 'application/json',
                data: JSON.stringify(sessionData),
                success: function(response) {
                    if (response.success) {
                        closeSessionModal();
                        loadSessions();
                    } else {
                        alert('Error: ' + (response.error || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('Error saving session');
                }
            });
        }

        function editSession(id) {
            $.get('api/sessions.php?id=' + id, function(session) {
                openSessionModal(session);
            });
        }

        function deleteSession(id) {
            if (confirm('Are you sure you want to delete this session?')) {
                $.ajax({
                    url: 'api/sessions.php?id=' + id,
                    method: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            loadSessions();
                        } else {
                            alert('Error deleting session');
                        }
                    }
                });
            }
        }
    </script>
</body>
</html>

