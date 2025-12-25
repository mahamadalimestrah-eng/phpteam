<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: ../login.php");
    exit();
}

// Include database connection
require_once('../connect.php');
if (!isset($_SESSION['cid'])) {
    // You can redirect, or set a default, or throw an error
    die("Coach ID is missing in session. Please log in again.");
}
$coach_id = $_SESSION['cid'];
$today = date('Y-m-d');

// Fetch Today's Attendance
$attendance_query = "SELECT m.fname, m.lname, s.sectype, s.sessiontime, a.status, a.attendance_date
                     FROM attendance a
                     JOIN member m ON a.mid = m.mid
                     JOIN section s ON a.section_id = s.section_id
                     WHERE a.cid = '$coach_id' AND a.attendance_date = '$today'
                     ORDER BY a.session_time";
$attendance_result = mysqli_query($conn, $attendance_query);

// Fetch Member Progress
$progress_query = "SELECT m.fname, m.lname, p.current_weight, p.target_weight, 
                   p.progress_percentage, p.last_updated
                   FROM member m
                   JOIN progress p ON m.mid = p.mid
                   WHERE m.cid = '$coach_id'
                   ORDER BY p.last_updated DESC";
$progress_result = mysqli_query($conn, $progress_query);

// Calculate Statistics
$stats_query = "SELECT 
                COUNT(CASE WHEN a.status = 'Present' THEN 1 END) as present_count,
                COUNT(*) as total_count,
                (COUNT(CASE WHEN a.status = 'Present' THEN 1 END) / COUNT(*)) * 100 as attendance_rate
                FROM attendance a
                WHERE a.cid = '$coach_id' AND a.attendance_date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Weekly attendance
$weekly_query = "SELECT COUNT(*) as weekly_count 
                 FROM attendance a 
                 WHERE a.cid = '$coach_id' AND a.attendance_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
$weekly_result = mysqli_query($conn, $weekly_query);
$weekly = mysqli_fetch_assoc($weekly_result);

// Goals achieved
$goals_query = "SELECT COUNT(*) as goals_achieved 
                FROM goals g 
                JOIN member m ON g.mid = m.mid 
                WHERE m.cid = '$coach_id' AND g.achieved = 1";
$goals_result = mysqli_query($conn, $goals_query);
$goals = mysqli_fetch_assoc($goals_result);

// Average progress
$avg_progress_query = "SELECT AVG(p.progress_percentage) as avg_progress 
                       FROM progress p 
                       JOIN member m ON p.mid = m.mid 
                       WHERE m.cid = '$coach_id'";
$avg_progress_result = mysqli_query($conn, $avg_progress_query);
$avg_progress = mysqli_fetch_assoc($avg_progress_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach - Progress & Attendance</title>
    <link rel="stylesheet" href="coach.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div id="sidebar">
        <h2>COACH PANEL</h2>
        <a href="home.php" class="nav-btn"><i class="fas fa-home"></i> Home</a>
        <a href="members.php" class="nav-btn"><i class="fas fa-users"></i> Members</a>
        <a href="schedule.php" class="nav-btn"><i class="fas fa-calendar"></i> Schedule</a>
        <a href="progress.php" class="nav-btn active"><i class="fas fa-chart-line"></i> Progress</a>
        <a href="dashboardcoach.php" class="nav-btn"><i class="fas fa-user"></i> Personal INFO</a>
        <a href="../logout.php" class="nav-btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div id="main">
        <div id="topBar">
            <h1>Progress & Attendance</h1>
            <div id="account">
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-percentage"></i>
                    <div>
                        <h3>Overall Attendance</h3>
                        <p class="stat-number"><?php echo round($stats['attendance_rate'] ?? 0); ?>%</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <div>
                        <h3>Avg. Progress</h3>
                        <p class="stat-number">+<?php echo round($avg_progress['avg_progress'] ?? 0); ?>%</p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-check"></i>
                    <div>
                        <h3>This Week</h3>
                        <p class="stat-number"><?php echo $weekly['weekly_count'] ?? 0; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trophy"></i>
                    <div>
                        <h3>Goals Achieved</h3>
                        <p class="stat-number"><?php echo $goals['goals_achieved'] ?? 0; ?></p>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <h2>Today's Attendance</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Session</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($attendance_result) > 0) {
                            while($row = mysqli_fetch_assoc($attendance_result)) { 
                                $status_class = strtolower($row['status']);
                                if($status_class == 'present') $status_class = 'success';
                                elseif($status_class == 'absent') $status_class = 'danger';
                                else $status_class = 'warning';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?></td>
                            <td><?php echo htmlspecialchars($row['sectype']); ?></td>
                            <td><?php echo htmlspecialchars($row['sessiontime']); ?></td>
                            <td><span class="badge <?php echo $status_class; ?>"><?php echo $row['status']; ?></span></td>
                            <td>
                                <button class="action-icon" title="View Details"><i class="fas fa-info-circle"></i></button>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center;'>No attendance records for today</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <div class="dashboard-section">
                <h2>Member Progress Tracking</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Current Weight</th>
                            <th>Target Weight</th>
                            <th>Progress</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($progress_result) > 0) {
                            while($row = mysqli_fetch_assoc($progress_result)) { 
                                $progress_percent = $row['progress_percentage'];
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['fname'] . ' ' . $row['lname']); ?></td>
                            <td><?php echo $row['current_weight']; ?> kg</td>
                            <td><?php echo $row['target_weight']; ?> kg</td>
                            <td>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: <?php echo $progress_percent; ?>%"><?php echo $progress_percent; ?>%</div>
                                </div>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($row['last_updated'])); ?></td>
                            <td>
                                <button class="action-icon" title="Update"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align:center;'>No progress records found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>