<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Statistics - Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>📈 Reports & Statistics</h1>
            <nav>
                <a href="index.php">Dashboard</a>
                <a href="students.php">Students</a>
                <a href="sessions.php">Sessions</a>
                <a href="attendance.php">Attendance</a>
                <a href="reports.php" class="active">Reports</a>
            </nav>
        </header>

        <main>
            <div class="reports-page">
                <!-- Overall Statistics -->
                <div class="report-section">
                    <h2>📊 Overall Statistics</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">👥</div>
                            <div class="stat-info">
                                <h3 id="total-students-stat">0</h3>
                                <p>Total Students</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">📅</div>
                            <div class="stat-info">
                                <h3 id="total-sessions-stat">0</h3>
                                <p>Total Sessions</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">📝</div>
                            <div class="stat-info">
                                <h3 id="total-records-stat">0</h3>
                                <p>Attendance Records</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">✅</div>
                            <div class="stat-info">
                                <h3 id="attendance-rate-stat">0%</h3>
                                <p>Overall Attendance Rate</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">🎯</div>
                            <div class="stat-info">
                                <h3 id="participation-rate-stat">0%</h3>
                                <p>Participation Rate</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Rate Visual -->
                <div class="report-section">
                    <h2>📈 Attendance Overview</h2>
                    <div class="chart-container">
                        <div class="progress-bar-container">
                            <div class="progress-label">Overall Attendance Rate</div>
                            <div class="progress-bar">
                                <div class="progress-fill" id="attendance-progress" style="width: 0%"></div>
                            </div>
                            <div class="progress-value" id="attendance-value">0%</div>
                        </div>
                        <div class="progress-bar-container">
                            <div class="progress-label">Participation Rate</div>
                            <div class="progress-bar">
                                <div class="progress-fill participation" id="participation-progress" style="width: 0%"></div>
                            </div>
                            <div class="progress-value" id="participation-value">0%</div>
                        </div>
                    </div>
                </div>

                <!-- Best Attendance -->
                <div class="report-section">
                    <h2>⭐ Top Students (Best Attendance)</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Present</th>
                                    <th>Total</th>
                                    <th>Rate</th>
                                </tr>
                            </thead>
                            <tbody id="best-attendance-tbody">
                                <tr><td colspan="6" class="loading-text">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Most Absences -->
                <div class="report-section">
                    <h2>⚠️ Students with Most Absences</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Absences</th>
                                </tr>
                            </thead>
                            <tbody id="most-absences-tbody">
                                <tr><td colspan="4" class="loading-text">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Attendance by Group -->
                <div class="report-section">
                    <h2>👥 Attendance by Group</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Group ID</th>
                                    <th>Students</th>
                                    <th>Total Records</th>
                                    <th>Present</th>
                                    <th>Attendance Rate</th>
                                </tr>
                            </thead>
                            <tbody id="by-group-tbody">
                                <tr><td colspan="5" class="loading-text">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Attendance by Session -->
                <div class="report-section">
                    <h2>📅 Recent Sessions Attendance</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Course</th>
                                    <th>Group</th>
                                    <th>Present</th>
                                    <th>Absent</th>
                                    <th>Rate</th>
                                </tr>
                            </thead>
                            <tbody id="by-session-tbody">
                                <tr><td colspan="6" class="loading-text">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Students without records -->
                <div class="report-section">
                    <h2>📋 Students Without Attendance Records</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Group ID</th>
                                </tr>
                            </thead>
                            <tbody id="no-records-tbody">
                                <tr><td colspan="3" class="loading-text">Loading...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="js/script.js"></script>
    <script>
        $(document).ready(function() {
            loadReports();
        });

        function loadReports() {
            $.get('api/reports.php', function(stats) {
                // Overall statistics
                $('#total-students-stat').text(stats.total_students);
                $('#total-sessions-stat').text(stats.total_sessions);
                $('#total-records-stat').text(stats.total_records);
                $('#attendance-rate-stat').text(stats.attendance_rate + '%');
                $('#participation-rate-stat').text(stats.participation_rate + '%');

                // Progress bars
                $('#attendance-progress').css('width', stats.attendance_rate + '%');
                $('#attendance-value').text(stats.attendance_rate + '%');
                $('#participation-progress').css('width', stats.participation_rate + '%');
                $('#participation-value').text(stats.participation_rate + '%');

                // Best attendance
                let bestHtml = '';
                if (stats.best_attendance.length > 0) {
                    stats.best_attendance.forEach((student, index) => {
                        bestHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${student.student_id}</td>
                                <td>${student.last_name}, ${student.first_name}</td>
                                <td>${student.present_count}</td>
                                <td>${student.total_records}</td>
                                <td><span class="rate-badge high">${student.attendance_percentage}%</span></td>
                            </tr>
                        `;
                    });
                } else {
                    bestHtml = '<tr><td colspan="6">No attendance records found</td></tr>';
                }
                $('#best-attendance-tbody').html(bestHtml);

                // Most absences
                let absencesHtml = '';
                if (stats.most_absences.length > 0) {
                    stats.most_absences.forEach((student, index) => {
                        absencesHtml += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${student.student_id}</td>
                                <td>${student.last_name}, ${student.first_name}</td>
                                <td><span class="rate-badge low">${student.absences}</span></td>
                            </tr>
                        `;
                    });
                } else {
                    absencesHtml = '<tr><td colspan="4">No absences recorded</td></tr>';
                }
                $('#most-absences-tbody').html(absencesHtml);

                // By group
                let groupHtml = '';
                if (stats.by_group.length > 0) {
                    stats.by_group.forEach(group => {
                        const rate = group.total_records > 0 ? group.attendance_rate : 0;
                        groupHtml += `
                            <tr>
                                <td>${group.group_id}</td>
                                <td>${group.students_count}</td>
                                <td>${group.total_records || 0}</td>
                                <td>${group.present_count || 0}</td>
                                <td><span class="rate-badge ${rate >= 80 ? 'high' : rate >= 60 ? 'medium' : 'low'}">${rate}%</span></td>
                            </tr>
                        `;
                    });
                } else {
                    groupHtml = '<tr><td colspan="5">No group data available</td></tr>';
                }
                $('#by-group-tbody').html(groupHtml);

                // By session
                let sessionHtml = '';
                if (stats.by_session.length > 0) {
                    stats.by_session.forEach(session => {
                        const date = new Date(session.date);
                        const rate = session.total_records > 0 ? session.attendance_rate : 0;
                        sessionHtml += `
                            <tr>
                                <td>${date.toLocaleDateString()}</td>
                                <td>${session.course_id}</td>
                                <td>${session.group_id}</td>
                                <td>${session.present_count || 0}</td>
                                <td>${session.absent_count || 0}</td>
                                <td><span class="rate-badge ${rate >= 80 ? 'high' : rate >= 60 ? 'medium' : 'low'}">${rate}%</span></td>
                            </tr>
                        `;
                    });
                } else {
                    sessionHtml = '<tr><td colspan="6">No session data available</td></tr>';
                }
                $('#by-session-tbody').html(sessionHtml);

                // No records
                let noRecordsHtml = '';
                if (stats.no_records.length > 0) {
                    stats.no_records.forEach(student => {
                        noRecordsHtml += `
                            <tr>
                                <td>${student.student_id}</td>
                                <td>${student.last_name}, ${student.first_name}</td>
                                <td>${student.group_id || '-'}</td>
                            </tr>
                        `;
                    });
                } else {
                    noRecordsHtml = '<tr><td colspan="3">All students have attendance records</td></tr>';
                }
                $('#no-records-tbody').html(noRecordsHtml);
            }).fail(function() {
                alert('Error loading reports data');
            });
        }
    </script>
</body>
</html>

