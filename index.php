<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance System - Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>📊 Attendance System</h1>
            <nav>
                <a href="index.php" class="active">Dashboard</a>
                <a href="students.php">Students</a>
                <a href="sessions.php">Sessions</a>
                <a href="attendance.php">Attendance</a>
                <a href="reports.php">Reports</a>
            </nav>
        </header>

        <main>
            <div class="dashboard">
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">👥</div>
                        <div class="stat-info">
                            <h3 id="total-students">0</h3>
                            <p>Total Students</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📅</div>
                        <div class="stat-info">
                            <h3 id="total-sessions">0</h3>
                            <p>Total Sessions</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">✅</div>
                        <div class="stat-info">
                            <h3 id="open-sessions">0</h3>
                            <p>Open Sessions</p>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon">📝</div>
                        <div class="stat-info">
                            <h3 id="total-records">0</h3>
                            <p>Attendance Records</p>
                        </div>
                    </div>
                </div>

                <div class="recent-section">
                    <h2>Recent Sessions</h2>
                    <div id="recent-sessions" class="sessions-list"></div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/script.js"></script>
    <script>
        $(document).ready(function() {
            loadDashboardStats();
            loadRecentSessions();
        });

        function loadDashboardStats() {
            $.get('api/students.php', function(students) {
                $('#total-students').text(students.length);
            });

            $.get('api/sessions.php', function(sessions) {
                $('#total-sessions').text(sessions.length);
                const openSessions = sessions.filter(s => s.status === 'open').length;
                $('#open-sessions').text(openSessions);
            });

            $.get('api/attendance.php', function(records) {
                $('#total-records').text(records.length);
            });
        }

        function loadRecentSessions() {
            $.get('api/sessions.php', function(sessions) {
                const recentSessions = sessions.slice(0, 5);
                let html = '';
                recentSessions.forEach(session => {
                    const date = new Date(session.date);
                    html += `
                        <div class="session-item">
                            <div class="session-date">${date.toLocaleDateString()}</div>
                            <div class="session-info">
                                <span>Course: ${session.course_id} | Group: ${session.group_id}</span>
                                <span class="status-badge ${session.status}">${session.status}</span>
                            </div>
                        </div>
                    `;
                });
                $('#recent-sessions').html(html || '<p>No sessions found</p>');
            });
        }
    </script>
</body>
</html>

