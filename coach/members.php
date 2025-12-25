<?php
session_start();
if (!isset($_SESSION['cid'])) {
    header("Location: ../login.php");
    exit();
}

require_once('../connect.php');
if (!isset($_SESSION['cid'])) {
    // You can redirect, or set a default, or throw an error
    die("Coach ID is missing in session. Please log in again.");
}
$coach_id = $_SESSION['cid'];

// Handle updating member details
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_member'])) {
    $member_id = mysqli_real_escape_string($conn, $_POST['member_id']);
    $current_weight = mysqli_real_escape_string($conn, $_POST['current_weight']);
    $target_weight = mysqli_real_escape_string($conn, $_POST['target_weight']);
    $height = mysqli_real_escape_string($conn, $_POST['height']);
    $goal_description = mysqli_real_escape_string($conn, $_POST['goal_description']);
    $goal_target_date = mysqli_real_escape_string($conn, $_POST['goal_target_date']);
    
    // Get or set initial weight
    $check_initial = "SELECT initial_weight FROM progress WHERE mid = '$member_id'";
    $initial_result = mysqli_query($conn, $check_initial);
    
    if(mysqli_num_rows($initial_result) > 0) {
        $initial_row = mysqli_fetch_assoc($initial_result);
        $initial_weight = $initial_row['initial_weight'];
    } else {
        // First time - use member's current weight as initial
        $get_member_weight = "SELECT weight FROM member WHERE mid = '$member_id'";
        $weight_result = mysqli_query($conn, $get_member_weight);
        $weight_row = mysqli_fetch_assoc($weight_result);
        $initial_weight = $weight_row['weight'];
    }
    
    // Update member weight and height
    $update_member = "UPDATE member SET height = '$height' WHERE mid = '$member_id' AND cid = '$coach_id'";
    mysqli_query($conn, $update_member);
    
    // Calculate progress percentage based on INITIAL weight
    $weight_diff = abs($initial_weight - $current_weight);
    $target_diff = abs($initial_weight - $target_weight);
    $progress_percentage = $target_diff > 0 ? round(($weight_diff / $target_diff) * 100) : 0;
    $progress_percentage = min($progress_percentage, 100); // Cap at 100%
    
    // Update or insert progress
    $check_progress = "SELECT progress_id FROM progress WHERE mid = '$member_id'";
    $progress_exists = mysqli_query($conn, $check_progress);
    
    if(mysqli_num_rows($progress_exists) > 0) {
        $update_progress = "UPDATE progress SET 
                           current_weight = '$current_weight', 
                           target_weight = '$target_weight',
                           progress_percentage = '$progress_percentage',
                           last_updated = CURDATE()
                           WHERE mid = '$member_id'";
        mysqli_query($conn, $update_progress);
    } else {
        $insert_progress = "INSERT INTO progress (mid, initial_weight, current_weight, target_weight, progress_percentage, last_updated) 
                           VALUES ('$member_id', '$initial_weight', '$current_weight', '$target_weight', '$progress_percentage', CURDATE())";
        mysqli_query($conn, $insert_progress);
    }
    
    // Update or insert goal
    if(!empty($goal_description)) {
        $check_goal = "SELECT goal_id FROM goals WHERE mid = '$member_id' AND achieved = 0 ORDER BY goal_id DESC LIMIT 1";
        $goal_exists = mysqli_query($conn, $check_goal);
        
        if(mysqli_num_rows($goal_exists) > 0) {
            $goal_row = mysqli_fetch_assoc($goal_exists);
            $update_goal = "UPDATE goals SET 
                           goal_description = '$goal_description',
                           target_date = '$goal_target_date'
                           WHERE goal_id = '{$goal_row['goal_id']}'";
            mysqli_query($conn, $update_goal);
        } else {
            $insert_goal = "INSERT INTO goals (mid, goal_description, target_date, achieved) 
                           VALUES ('$member_id', '$goal_description', '$goal_target_date', 0)";
            mysqli_query($conn, $insert_goal);
        }
    }
    
    echo "<script>alert('Member details updated successfully!'); window.location.href='members.php';</script>";
    exit();
}

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Fetch members assigned to this coach
$members_query = "SELECT m.mid, m.fname, m.lname, m.age, m.gender, m.phonenb, 
                  m.sub_date, m.end_date, m.weight, m.height, s.sectype,
                  p.initial_weight, p.current_weight, p.target_weight, p.progress_percentage,
                  g.goal_description, g.target_date as goal_target_date, g.achieved
                  FROM member m
                  LEFT JOIN section s ON m.section_id = s.section_id
                  LEFT JOIN progress p ON m.mid = p.mid
                  LEFT JOIN goals g ON m.mid = g.mid AND g.achieved = 0
                  WHERE m.cid = '$coach_id'";

if (!empty($search)) {
    $members_query .= " AND (m.fname LIKE '%$search%' OR m.lname LIKE '%$search%' OR m.phonenb LIKE '%$search%')";
}

$members_query .= " ORDER BY m.fname ASC";
$members_result = mysqli_query($conn, $members_query);

// Get statistics
$stats_query = "SELECT COUNT(*) as total_members FROM member WHERE cid = '$coach_id'";
$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

$active_query = "SELECT COUNT(*) as active_members FROM member WHERE cid = '$coach_id' AND end_date >= CURDATE()";
$active_result = mysqli_query($conn, $active_query);
$active = mysqli_fetch_assoc($active_result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coach - Members</title>
    <link rel="stylesheet" href="coach.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            overflow-y: auto;
        }
        .modal-content {
            background-color: #1a1a1a;
            margin: 2% auto;
            padding: 30px;
            border: 1px solid #f7c843;
            width: 700px;
            max-width: 95%;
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
        .member-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .detail-card {
            background: #111;
            padding: 15px;
            border-radius: 8px;
            border-left: 3px solid #f7c843;
        }
        .detail-card h4 {
            color: #f7c843;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .detail-card p {
            margin: 5px 0;
            font-size: 16px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #f7c843;
            font-weight: bold;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            background: #111;
            border: 1px solid #444;
            color: #fff;
            border-radius: 5px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .progress-display {
            background: #111;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: center;
        }
        .progress-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(#f7c843 var(--progress), #333 0deg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            position: relative;
        }
        .progress-circle::before {
            content: '';
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #111;
        }
        .progress-value {
            position: relative;
            z-index: 1;
            font-size: 24px;
            font-weight: bold;
            color: #f7c843;
        }
        .weight-info {
            background: #1a1a1a;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 3px solid #4CAF50;
        }
        .weight-info h4 {
            color: #f7c843;
            margin-bottom: 10px;
        }
        .weight-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            padding: 5px 0;
            border-bottom: 1px solid #333;
        }
        .weight-row:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div id="sidebar">
        <h2>COACH PANEL</h2>
        <a href="home.php" class="nav-btn"><i class="fas fa-home"></i> Home</a>
        <a href="members.php" class="nav-btn active"><i class="fas fa-users"></i> Members</a>
        <a href="schedule.php" class="nav-btn"><i class="fas fa-calendar"></i> Schedule</a>
        <a href="progress.php" class="nav-btn"><i class="fas fa-chart-line"></i> Progress</a>
        <a href="dashboardcoach.php" class="nav-btn"><i class="fas fa-user"></i> Personal INFO</a>
        <a href="../logout.php" class="nav-btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div id="main">
        <div id="topBar">
            <h1>Members Management</h1>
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
                        <p class="stat-number"><?php echo $stats['total_members']; ?></p>
                    </div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-user-check"></i>
                    <div>
                        <h3>Active Members</h3>
                        <p class="stat-number"><?php echo $active['active_members']; ?></p>
                    </div>
                </div>
            </div>

            <div class="dashboard-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>All Members</h2>
                    <form method="GET" action="" style="display: flex; gap: 10px;">
                        <input type="text" name="search" placeholder="Search by name or phone..." 
                               value="<?php echo htmlspecialchars($search); ?>"
                               style="padding: 8px 15px; border: 1px solid #444; background: #1a1a1a; color: #fff; border-radius: 5px; width: 300px;">
                        <button type="submit" class="btn" style="padding: 8px 20px;">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <?php if(!empty($search)) { ?>
                        <a href="members.php" class="btn" style="padding: 8px 20px; background: #666;">
                            <i class="fas fa-times"></i> Clear
                        </a>
                        <?php } ?>
                    </form>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Section</th>
                            <th>Current Goal</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($members_result) > 0) {
                            while($row = mysqli_fetch_assoc($members_result)) { 
                                $full_name = $row['fname'] . ' ' . $row['lname'];
                                $end_date = strtotime($row['end_date']);
                                $today = time();
                                $is_active = $end_date >= $today;
                                $days_left = ceil(($end_date - $today) / (60 * 60 * 24));
                        ?>
                        <tr style="cursor: pointer;" onclick='openMemberModal(<?php echo json_encode($row); ?>)'>
                            <td>
                                <strong><?php echo htmlspecialchars($full_name); ?></strong><br>
                                <small style="color: #888;"><?php echo $row['age']; ?> years, <?php echo $row['gender']; ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($row['phonenb']); ?></td>
                            <td><?php echo htmlspecialchars($row['sectype'] ?? 'N/A'); ?></td>
                            <td>
                                <?php if($row['goal_description']) { ?>
                                    <?php echo htmlspecialchars($row['goal_description']); ?><br>
                                    <small style="color: #f7c843;">Due: <?php echo date('M d, Y', strtotime($row['goal_target_date'])); ?></small>
                                <?php } else { ?>
                                    <span style="color: #888;">No goal set</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if($is_active) { ?>
                                    <span class="badge success">Active</span>
                                <?php } else { ?>
                                    <span class="badge danger">Expired</span>
                                <?php } ?>
                            </td>
                            <td>
                                <?php if($row['progress_percentage'] !== null) { ?>
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: <?php echo $row['progress_percentage']; ?>%">
                                            <?php echo $row['progress_percentage']; ?>%
                                        </div>
                                    </div>
                                    <small style="color: #888;"><?php echo $row['current_weight']; ?>kg / <?php echo $row['target_weight']; ?>kg</small>
                                <?php } else { ?>
                                    <span style="color: #888;">No data</span>
                                <?php } ?>
                            </td>
                            <td>
                                <button class="action-icon" title="View/Edit Details" onclick='event.stopPropagation(); openMemberModal(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center;'>No members found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Member Details Modal -->
    <div id="memberModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeMemberModal()">&times;</span>
            <h2 style="color: #f7c843; margin-bottom: 20px;">
                <i class="fas fa-user"></i> Member Details & Progress
            </h2>
            
            <!-- Member Info Display -->
            <div class="member-detail-grid">
                <div class="detail-card">
                    <h4><i class="fas fa-user"></i> Personal Info</h4>
                    <p><strong>Name:</strong> <span id="detail_name"></span></p>
                    <p><strong>Age:</strong> <span id="detail_age"></span></p>
                    <p><strong>Gender:</strong> <span id="detail_gender"></span></p>
                    <p><strong>Phone:</strong> <span id="detail_phone"></span></p>
                </div>
                <div class="detail-card">
                    <h4><i class="fas fa-dumbbell"></i> Membership</h4>
                    <p><strong>Section:</strong> <span id="detail_section"></span></p>
                    <p><strong>Joined:</strong> <span id="detail_joined"></span></p>
                    <p><strong>Expires:</strong> <span id="detail_expires"></span></p>
                    <p><strong>Status:</strong> <span id="detail_status"></span></p>
                </div>
            </div>

            <!-- Weight Journey -->
            <div class="weight-info">
                <h4><i class="fas fa-chart-line"></i> Weight Journey</h4>
                <div class="weight-row">
                    <span style="color: #888;">Initial Weight:</span>
                    <strong id="initial_weight_display">--</strong>
                </div>
                <div class="weight-row">
                    <span style="color: #888;">Current Weight:</span>
                    <strong id="current_weight_display">--</strong>
                </div>
                <div class="weight-row">
                    <span style="color: #888;">Target Weight:</span>
                    <strong id="target_weight_display">--</strong>
                </div>
                <div class="weight-row">
                    <span style="color: #f7c843;">Weight Change:</span>
                    <strong id="weight_change_display" style="color: #f7c843;">--</strong>
                </div>
            </div>

            <!-- Progress Display -->
            <div class="progress-display">
                <h3 style="color: #f7c843; margin-bottom: 15px;">Overall Progress</h3>
                <div class="progress-circle" id="progress_circle">
                    <span class="progress-value" id="progress_percent">0%</span>
                </div>
                <p style="color: #888; margin-top: 10px;">Based on initial weight to target</p>
            </div>

            <!-- Edit Form -->
            <form method="POST" action="">
                <input type="hidden" name="member_id" id="edit_member_id">
                
                <h3 style="color: #f7c843; margin: 20px 0 15px;">Update Measurements</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label><i class="fas fa-weight"></i> Current Weight (kg) *</label>
                        <input type="number" step="0.1" name="current_weight" id="edit_current_weight" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-bullseye"></i> Target Weight (kg) *</label>
                        <input type="number" step="0.1" name="target_weight" id="edit_target_weight" required>
                    </div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-ruler-vertical"></i> Height (cm) *</label>
                    <input type="number" name="height" id="edit_height" required>
                </div>

                <h3 style="color: #f7c843; margin: 20px 0 15px;">Set Goal</h3>
                <div class="form-group">
                    <label><i class="fas fa-flag"></i> Goal Description</label>
                    <textarea name="goal_description" id="edit_goal" rows="3" placeholder="e.g., Lose 10kg, Build muscle mass, etc."></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-calendar-alt"></i> Target Date</label>
                    <input type="date" name="goal_target_date" id="edit_goal_date" min="<?php echo date('Y-m-d'); ?>">
                </div>

                <button type="submit" name="update_member" class="btn" style="width: 100%; margin-top: 20px;">
                    <i class="fas fa-save"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    <script>
        function openMemberModal(member) {
            // Set personal info
            document.getElementById('detail_name').textContent = member.fname + ' ' + member.lname;
            document.getElementById('detail_age').textContent = member.age + ' years';
            document.getElementById('detail_gender').textContent = member.gender;
            document.getElementById('detail_phone').textContent = member.phonenb;
            
            // Set membership info
            document.getElementById('detail_section').textContent = member.sectype || 'N/A';
            document.getElementById('detail_joined').textContent = new Date(member.sub_date).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'});
            document.getElementById('detail_expires').textContent = new Date(member.end_date).toLocaleDateString('en-US', {year: 'numeric', month: 'short', day: 'numeric'});
            
            const isActive = new Date(member.end_date) >= new Date();
            document.getElementById('detail_status').innerHTML = isActive ? 
                '<span class="badge success">Active</span>' : 
                '<span class="badge danger">Expired</span>';
            
            // Set weight journey
            const initialWeight = member.initial_weight || member.weight;
            const currentWeight = member.current_weight || member.weight;
            const targetWeight = member.target_weight || 0;
            const weightChange = (initialWeight - currentWeight).toFixed(1);
            
            document.getElementById('initial_weight_display').textContent = initialWeight + ' kg';
            document.getElementById('current_weight_display').textContent = currentWeight + ' kg';
            document.getElementById('target_weight_display').textContent = targetWeight ? targetWeight + ' kg' : 'Not set';
            document.getElementById('weight_change_display').textContent = (weightChange > 0 ? '-' : '+') + Math.abs(weightChange) + ' kg';
            
            // Set progress (based on initial weight)
            const progress = member.progress_percentage || 0;
            document.getElementById('progress_percent').textContent = progress + '%';
            document.getElementById('progress_circle').style.setProperty('--progress', (progress * 3.6) + 'deg');
            
            // Set form values
            document.getElementById('edit_member_id').value = member.mid;
            document.getElementById('edit_current_weight').value = currentWeight;
            document.getElementById('edit_target_weight').value = targetWeight || '';
            document.getElementById('edit_height').value = member.height;
            document.getElementById('edit_goal').value = member.goal_description || '';
            document.getElementById('edit_goal_date').value = member.goal_target_date || '';
            
            document.getElementById('memberModal').style.display = 'block';
        }

        function closeMemberModal() {
            document.getElementById('memberModal').style.display = 'none';
        }

        window.onclick = function(event) {
            var modal = document.getElementById('memberModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>