<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: ../login.php");
    exit();
}

include('../connect.php');
if (!isset($_SESSION['cid'])) {
    // You can redirect, or set a default, or throw an error
    die("Coach ID is missing in session. Please log in again.");
}
$coach_id = $_SESSION['cid'];

// Handle updating session status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $attendance_id = mysqli_real_escape_string($conn, $_POST['attendance_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $update_query = "UPDATE attendance SET status = '$new_status' WHERE attendance_id = '$attendance_id' AND cid = '$coach_id'";
    
    if(mysqli_query($conn, $update_query)) {
        echo "<script>alert('Status updated successfully!'); window.location.href='schedule.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating status: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle adding new session
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_session'])) {
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $section_id = mysqli_real_escape_string($conn, $_POST['section_id']);
    $session_date = mysqli_real_escape_string($conn, $_POST['session_date']);
    $session_time = mysqli_real_escape_string($conn, $_POST['session_time']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    $insert_query = "INSERT INTO attendance (mid, cid, section_id, attendance_date, session_time, status) 
                     VALUES ('$member_id', '$coach_id', '$section_id', '$session_date', '$session_time', 'Pending')";
    
    if(mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Session added successfully!'); window.location.href='schedule.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error adding session: " . mysqli_error($conn) . "');</script>";
    }
}

// Get current week range
$current_week = isset($_GET['week']) ? (int)$_GET['week'] : 0;
$week_start = date('Y-m-d', strtotime("this week monday + $current_week weeks"));
$week_end = date('Y-m-d', strtotime("this week sunday + $current_week weeks"));

// Fetch schedule for the week
$schedule_query = "SELECT a.attendance_id, m.fname, m.lname, s.sectype, s.sessiontime,
                   a.attendance_date, a.session_time, a.status
                   FROM attendance a
                   JOIN member m ON a.mid = m.mid
                   JOIN section s ON a.section_id = s.section_id
                   WHERE a.cid = '$coach_id' 
                   AND a.attendance_date BETWEEN '$week_start' AND '$week_end'
                   ORDER BY a.attendance_date, a.session_time";
$schedule_result = mysqli_query($conn, $schedule_query);

// Organize by day
$schedule_by_day = [];
while($row = mysqli_fetch_assoc($schedule_result)) {
    $day = date('l', strtotime($row['attendance_date']));
    $schedule_by_day[$day][] = $row;
}

// Fetch members for dropdown
$members_query = "SELECT mid, fname, lname FROM member WHERE cid = '$coach_id'";
$members_result = mysqli_query($conn, $members_query);

// Fetch sections
$admin_query = "SELECT Admin_id FROM coach WHERE cid = '$coach_id' LIMIT 1";
$admin_result = mysqli_query($conn, $admin_query);
$admin_row = mysqli_fetch_assoc($admin_result);
$admin_id = $admin_row ? $admin_row['Admin_id'] : null;

$sections_query = "
    SELECT section_id, sectype 
    FROM section 
    WHERE admin_id = '$admin_id'
";
$sections_result = mysqli_query($conn, $sections_query);

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach - Schedule</title>
    <link rel="stylesheet" href="coach.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .week-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #1a1a1a;
            border-radius: 8px;
        }
        .schedule-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .day-card {
            background: #1a1a1a;
            border-radius: 8px;
            padding: 15px;
            border-left: 4px solid #f7c843;
        }
        .day-card h3 {
            color: #f7c843;
            margin-bottom: 15px;
            font-size: 18px;
        }
        .session-item {
            background: #111;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 10px;
            border-left: 3px solid #4CAF50;
            cursor: pointer;
            transition: all 0.3s;
        }
        .session-item:hover {
            transform: translateX(5px);
            box-shadow: 0 2px 8px rgba(247, 200, 67, 0.2);
        }
        .session-item.pending {
            border-left-color: #FFA500;
        }
        .session-item.absent {
            border-left-color: #f44336;
        }
        .session-time {
            color: #f7c843;
            font-weight: bold;
            font-size: 14px;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
        }
        .modal-content {
            background-color: #1a1a1a;
            margin: 5% auto;
            padding: 30px;
            border: 1px solid #f7c843;
            width: 500px;
            max-width: 90%;
            border-radius: 10px;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: #f7c843;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #f7c843;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            background: #111;
            border: 1px solid #444;
            color: #fff;
            border-radius: 5px;
        }
        .status-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }
        .status-btn {
            flex: 1;
            padding: 12px;
            border: 2px solid #444;
            background: #111;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            font-weight: bold;
        }
        .status-btn:hover {
            transform: translateY(-2px);
        }
        .status-btn.present {
            border-color: #4CAF50;
        }
        .status-btn.present:hover, .status-btn.present.active {
            background: #4CAF50;
            color: #fff;
        }
        .status-btn.absent {
            border-color: #f44336;
        }
        .status-btn.absent:hover, .status-btn.absent.active {
            background: #f44336;
            color: #fff;
        }
        .status-btn.pending {
            border-color: #FFA500;
        }
        .status-btn.pending:hover, .status-btn.pending.active {
            background: #FFA500;
            color: #fff;
        }
    </style>
</head>
<body>
    <div id="sidebar">
        <h2>COACH PANEL</h2>
        <a href="home.php" class="nav-btn"><i class="fas fa-home"></i> Home</a>
        <a href="members.php" class="nav-btn"><i class="fas fa-users"></i> Members</a>
        <a href="schedule.php" class="nav-btn active"><i class="fas fa-calendar"></i> Schedule</a>
        <a href="progress.php" class="nav-btn"><i class="fas fa-chart-line"></i> Progress</a>
        <a href="dashboardcoach.php" class="nav-btn"><i class="fas fa-user"></i> Personal INFO</a>
        <a href="../logout.php" class="nav-btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div id="main">
        <div id="topBar">
            <h1>Training Schedule</h1>
            <div id="account">
                <span><?php echo date('F d, Y'); ?></span>
            </div>
        </div>

        <div class="content">
            <div class="week-navigation">
                <a href="?week=<?php echo $current_week - 1; ?>" class="btn">
                    <i class="fas fa-chevron-left"></i> Previous Week
                </a>
                <h3 style="color: #f7c843;">
                    Week of <?php echo date('M d', strtotime($week_start)); ?> - <?php echo date('M d, Y', strtotime($week_end)); ?>
                </h3>
                <div>
                    <a href="?week=0" class="btn" style="margin-right: 10px;">
                        <i class="fas fa-calendar-day"></i> This Week
                    </a>
                    <a href="?week=<?php echo $current_week + 1; ?>" class="btn">
                        Next Week <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>

            <button onclick="openAddModal()" class="btn" style="margin-bottom: 20px;">
                <i class="fas fa-plus"></i> Add New Session
            </button>

            <div class="schedule-grid">
                <?php foreach($days as $day) { 
                    $date = date('Y-m-d', strtotime("$week_start +".array_search($day, $days)." days"));
                ?>
                <div class="day-card">
                    <h3><?php echo $day; ?></h3>
                    <small style="color: #888;"><?php echo date('M d, Y', strtotime($date)); ?></small>
                    
                    <?php if(isset($schedule_by_day[$day]) && count($schedule_by_day[$day]) > 0) { 
                        foreach($schedule_by_day[$day] as $session) { 
                            $status_class = strtolower($session['status']);
                    ?>
                    <div class="session-item <?php echo $status_class; ?>" 
                         onclick='openEditModal(<?php echo json_encode($session); ?>)'>
                        <div class="session-time">
                            <i class="fas fa-clock"></i> <?php echo date('g:i A', strtotime($session['session_time'])); ?>
                        </div>
                        <div style="margin-top: 8px;">
                            <strong><?php echo htmlspecialchars($session['fname'] . ' ' . $session['lname']); ?></strong><br>
                            <small style="color: #888;"><?php echo htmlspecialchars($session['sectype']); ?></small>
                        </div>
                        <span class="badge <?php echo $status_class == 'present' ? 'success' : ($status_class == 'absent' ? 'danger' : 'warning'); ?>" 
                              style="margin-top: 8px; display: inline-block;">
                            <?php echo $session['status']; ?>
                        </span>
                    </div>
                    <?php } 
                    } else { ?>
                    <div style="text-align: center; padding: 20px; color: #666;">
                        <i class="fas fa-calendar-times" style="font-size: 30px; margin-bottom: 10px;"></i>
                        <p>No sessions</p>
                    </div>
                    <?php } ?>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- Add Session Modal -->
    <div id="sessionModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeAddModal()">&times;</span>
            <h2 style="color: #f7c843; margin-bottom: 20px;">Add New Session</h2>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>Member *</label>
                    <select name="member_id" required>
                        <option value="">Select Member</option>
                        <?php 
                        mysqli_data_seek($members_result, 0);
                        while($member = mysqli_fetch_assoc($members_result)) { 
                        ?>
                        <option value="<?php echo $member['mid']; ?>">
                            <?php echo htmlspecialchars($member['fname'] . ' ' . $member['lname']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Section *</label>
                    <select name="section_id" required>
                        <option value="">Select Section</option>
                        <?php while($section = mysqli_fetch_assoc($sections_result)) { ?>
                        <option value="<?php echo $section['section_id']; ?>">
                            <?php echo htmlspecialchars($section['sectype']); ?>
                        </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Date *</label>
                    <input type="date" name="session_date" required min="<?php echo date('Y-m-d'); ?>">
                </div>

                <div class="form-group">
                    <label>Time *</label>
                    <input type="time" name="session_time" required>
                </div>

                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" rows="3" placeholder="Additional notes..."></textarea>
                </div>

                <button type="submit" name="add_session" class="btn" style="width: 100%;">
                    <i class="fas fa-plus"></i> Add Session
                </button>
            </form>
        </div>
    </div>

    <!-- Edit Status Modal -->
    <div id="editStatusModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeEditModal()">&times;</span>
            <h2 style="color: #f7c843; margin-bottom: 20px;">Update Session Status</h2>
            
            <form method="POST" action="" id="editStatusForm">
                <input type="hidden" name="attendance_id" id="edit_attendance_id">
                
                <div style="margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong style="color: #f7c843;">Member:</strong>
                        <span id="edit_member_name"></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong style="color: #f7c843;">Section:</strong>
                        <span id="edit_section"></span>
                    </div>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                        <strong style="color: #f7c843;">Time:</strong>
                        <span id="edit_time"></span>
                    </div>
                    <div style="display: flex; justify-content: space-between;">
                        <strong style="color: #f7c843;">Date:</strong>
                        <span id="edit_date"></span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Update Status *</label>
                    <div class="status-buttons">
                        <button type="button" class="status-btn present" onclick="selectStatus('Present')">
                            <i class="fas fa-check-circle"></i><br>Present
                        </button>
                        <button type="button" class="status-btn absent" onclick="selectStatus('Absent')">
                            <i class="fas fa-times-circle"></i><br>Absent
                        </button>
                        <button type="button" class="status-btn pending" onclick="selectStatus('Pending')">
                            <i class="fas fa-clock"></i><br>Pending
                        </button>
                    </div>
                    <input type="hidden" name="status" id="selected_status" required>
                </div>

                <button type="submit" name="update_status" class="btn" style="width: 100%; margin-top: 20px;">
                    <i class="fas fa-save"></i> Save Status
                </button>
            </form>
        </div>
    </div>

    <script>
        function openAddModal() {
            document.getElementById('sessionModal').style.display = 'block';
        }

        function closeAddModal() {
            document.getElementById('sessionModal').style.display = 'none';
        }

        function openEditModal(session) {
            document.getElementById('edit_attendance_id').value = session.attendance_id;
            document.getElementById('edit_member_name').textContent = session.fname + ' ' + session.lname;
            document.getElementById('edit_section').textContent = session.sectype;
            document.getElementById('edit_time').textContent = new Date('2000-01-01 ' + session.session_time).toLocaleTimeString('en-US', {hour: 'numeric', minute: '2-digit', hour12: true});
            document.getElementById('edit_date').textContent = new Date(session.attendance_date).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'});
            
            // Set current status as selected
            selectStatus(session.status);
            
            document.getElementById('editStatusModal').style.display = 'block';
        }

        function closeEditModal() {
            document.getElementById('editStatusModal').style.display = 'none';
        }

        function selectStatus(status) {
            // Remove active class from all buttons
            document.querySelectorAll('.status-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to selected button
            const statusLower = status.toLowerCase();
            document.querySelector('.status-btn.' + statusLower).classList.add('active');
            
            // Set hidden input value
            document.getElementById('selected_status').value = status;
        }

        window.onclick = function(event) {
            var addModal = document.getElementById('sessionModal');
            var editModal = document.getElementById('editStatusModal');
            if (event.target == addModal) {
                addModal.style.display = 'none';
            }
            if (event.target == editModal) {
                editModal.style.display = 'none';
            }
        }
    </script>
</body>
</html>