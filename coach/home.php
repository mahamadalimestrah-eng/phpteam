<?php
session_start();
if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../login2.php");
    exit();
}
include '../connect.php';

if (!isset($_SESSION['cid'])) {
    // You can redirect, or set a default, or throw an error
    die("Coach ID is missing in session. Please log in again.");
}
$coach_id = $_SESSION['cid']; // Use the correct coach ID from session

$today = date('Y-m-d');

// Get Total Members
$members_query = "SELECT COUNT(*) as total_members FROM member WHERE cid = '$coach_id'";
$members_result = mysqli_query($conn, $members_query);
$members_data = mysqli_fetch_assoc($members_result);
$total_members = $members_data['total_members'];

// Get Today's Sessions
$sessions_query = "SELECT COUNT(*) as today_sessions 
                   FROM attendance 
                   WHERE cid = '$coach_id' AND attendance_date = '$today'";
$sessions_result = mysqli_query($conn, $sessions_query);
$sessions_data = mysqli_fetch_assoc($sessions_result);
$today_sessions = $sessions_data['today_sessions'];

// Get Active Programs (sections with active members)
$programs_query = "SELECT COUNT(DISTINCT m.section_id) as active_programs 
                   FROM member m 
                   WHERE m.cid = '$coach_id' AND m.end_date >= CURDATE()";
$programs_result = mysqli_query($conn, $programs_query);
$programs_data = mysqli_fetch_assoc($programs_result);
$active_programs = $programs_data['active_programs'];

// Get Achievements (goals achieved)
$achievements_query = "SELECT COUNT(*) as achievements 
                       FROM goals g 
                       JOIN member m ON g.mid = m.mid 
                       WHERE m.cid = '$coach_id' AND g.achieved = 1";
$achievements_result = mysqli_query($conn, $achievements_query);
$achievements_data = mysqli_fetch_assoc($achievements_result);
$achievements = $achievements_data['achievements'];

// Get upcoming sessions today
$upcoming_query = "SELECT m.fname, m.lname, s.sectype, a.session_time, a.status
                   FROM attendance a
                   JOIN member m ON a.mid = m.mid
                   JOIN section s ON a.section_id = s.section_id
                   WHERE a.cid = '$coach_id' 
                   AND a.attendance_date = '$today'
                   AND a.session_time >= CURTIME()
                   ORDER BY a.session_time ASC
                   LIMIT 5";
$upcoming_result = mysqli_query($conn, $upcoming_query);

// Get recent member activity
$activity_query = "SELECT m.fname, m.lname, m.sub_date, 'New Member' as activity_type
                   FROM member m
                   WHERE m.cid = '$coach_id'
                   ORDER BY m.sub_date DESC
                   LIMIT 5";
$activity_result = mysqli_query($conn, $activity_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="website icon" type="png" href="gymimage/icon2.png">
    <title>Coach - Home</title>
    <link rel="stylesheet" href="coach.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <div id="sidebar">
        <h2>COACH PANEL</h2>
        <a href="home.php" class="nav-btn active"><i class="fas fa-home"></i> Home</a>
        <a href="members.php" class="nav-btn"><i class="fas fa-users"></i> Members</a>
        <a href="schedule.php" class="nav-btn"><i class="fas fa-calendar"></i> Schedule</a>
        <a href="progress.php" class="nav-btn"><i class="fas fa-chart-line"></i> Progress</a>
         <a href="dashboardcoach.php" class="nav-btn"><i class="fas fa-user"></i> Personal INFO</a>
        <a href="../logout.php" class="nav-btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        
    </div>

    <div id="main">
        <div id="topBar">
           <h1>Welcome, Coach <?php echo htmlspecialchars($_SESSION['coach_name'] ?? 'Coach'); ?>!</h1>

            <div id="account">
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>

        <div class="content">
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <div>
                        <h3>Total Members</h3>
                        <p class="stat-number"><?php echo $total_members; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-check"></i>
                    <div>
                        <h3>Today's Sessions</h3>
                        <p class="stat-number"><?php echo $today_sessions; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-chart-line"></i>
                    <div>
                        <h3>Active Programs</h3>
                        <p class="stat-number"><?php echo $active_programs; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trophy"></i>
                    <div>
                        <h3>Achievements</h3>
                        <p class="stat-number"><?php echo $achievements; ?></p>
                    </div>
                </div>
            </div>

            <div class="quick-actions">
                <h2>Quick Actions</h2>
                <div class="action-grid">
                    <a href="members.php" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>View Members</span>
                    </a>
                    <a href="schedule.php" class="action-btn">
                        <i class="fas fa-calendar-plus"></i>
                        <span>Schedule Session</span>
                    </a>
                    <a href="progress.php" class="action-btn">
                        <i class="fas fa-clipboard-check"></i>
                        <span>Track Progress</span>
                    </a>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px;">
                <!-- Upcoming Sessions -->
                <div class="dashboard-section">
                    <h2>Upcoming Sessions Today</h2>
                    <?php if(mysqli_num_rows($upcoming_result) > 0) { ?>
                        <table style="margin-top: 15px;">
                            <thead>
                                <tr>
                                    <th>Time</th>
                                    <th>Member</th>
                                    <th>Section</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($session = mysqli_fetch_assoc($upcoming_result)) { 
                                    $status_class = strtolower($session['status']);
                                    if($status_class == 'present') $status_class = 'success';
                                    elseif($status_class == 'absent') $status_class = 'danger';
                                    else $status_class = 'warning';
                                ?>
                                <tr>
                                    <td><?php echo date('g:i A', strtotime($session['session_time'])); ?></td>
                                    <td><?php echo htmlspecialchars($session['fname'] . ' ' . $session['lname']); ?></td>
                                    <td><?php echo htmlspecialchars($session['sectype']); ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo $session['status']; ?></span></td>
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } else { ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-calendar-times" style="font-size: 40px; margin-bottom: 15px;"></i>
                            <p>No upcoming sessions today</p>
                        </div>
                    <?php } ?>
                </div>

                <!-- Recent Activity -->
                <div class="dashboard-section">
                    <h2>Recent Activity</h2>
                    <?php if(mysqli_num_rows($activity_result) > 0) { ?>
                        <div style="margin-top: 15px;">
                            <?php while($activity = mysqli_fetch_assoc($activity_result)) { ?>
                            <div style="padding: 12px; background: #1a1a1a; border-radius: 5px; margin-bottom: 10px; border-left: 3px solid #f7c843;">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <div>
                                        <strong><?php echo htmlspecialchars($activity['fname'] . ' ' . $activity['lname']); ?></strong>
                                        <br>
                                        <small style="color: #888;"><?php echo $activity['activity_type']; ?></small>
                                    </div>
                                    <small style="color: #f7c843;"><?php echo date('M d, Y', strtotime($activity['sub_date'])); ?></small>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    <?php } else { ?>
                        <div style="text-align: center; padding: 40px; color: #666;">
                            <i class="fas fa-inbox" style="font-size: 40px; margin-bottom: 15px;"></i>
                            <p>No recent activity</p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>