<?php
session_start();
include "../connect.php";
include "AdminFunctions.php";

if (!isset($_SESSION["login"]) || $_SESSION["login"] !== true) {
    header("Location: ../login2.php");
    exit();
}

$adminusername = $_SESSION['username'] ?? '';
$adminid = 0;
// Get total members


// get admin id
$stmt = $conn->prepare("SELECT Admin_id FROM users WHERE username=?");
$stmt->bind_param("s", $adminusername);
$stmt->execute();
$stmt->bind_result($adminid);
$stmt->fetch();
$stmt->close();
$stmt = $conn->prepare("SELECT COUNT(*) FROM member WHERE Admin_id = ?");
$stmt->bind_param("i", $adminid);
$stmt->execute();
$stmt->bind_result($totalMembers);
$stmt->fetch();
$stmt->close();

// Get total coaches
$stmt = $conn->prepare("SELECT COUNT(*) FROM coach WHERE Admin_id = ?");
$stmt->bind_param("i", $adminid);
$stmt->execute();
$stmt->bind_result($totalCoaches);
$stmt->fetch();
$stmt->close();
$stmt = $conn->prepare("SELECT COUNT(*) FROM product WHERE Admin_id = ?");
$stmt->bind_param("i",$adminid);
$stmt->execute();
$stmt->bind_result($totalProducts);
$stmt->fetch();
$stmt->close();
$stmt = $conn->prepare("SELECT COUNT(*) FROM section WHERE Admin_id = ?");
$stmt->bind_param("i",$adminid);
$stmt->execute();
$stmt->bind_result($totalSections);
$stmt->fetch();
$stmt->close();
// dashboard data
$dashboardresult = displaysales($adminid);
$gainmonth = getMonthlyGain($adminid);

// prepare chart data
$gainsByMonth = [];
for ($m = 1; $m <= 12; $m++) {
    $monthKey = date('Y') . "-" . sprintf("%02d", $m);
    $gainsByMonth[] = $gainmonth[$monthKey] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gym Admin Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<link rel="stylesheet" href="admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <h2 id="titledashboard"><i class="fas fa-dumbbell"></i> GYM ADMIN</h2>
    <a href="admindashboard.php" class="nav-btn active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="membersection.php" class="nav-btn"><i class="fas fa-users"></i> Members</a>
    <a href="coachsection.php" class="nav-btn"> <i class="fas fa-user-tie"></i> Coaches</a>
    <a href="productsection.php" class="nav-btn"><i class="fas fa-shopping-cart"></i> Products</a>
    <a href="section.php" class="nav-btn"><i class="fas fa-layer-group"></i> Sections</a>
    <a href="../logout.php" class="nav-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- MAIN -->
<div id="main">
    <h1>Dashboard</h1>
    <p class="welcome-message">Welcome! <?php echo htmlspecialchars($adminusername); ?> For gym admin page</p>

    <!-- First row of boxes -->
    <div class="firstboxes">
        <div class="info-box members-box">
            <i class="fas fa-users"></i>
            <div class="info-text">
                <h3>Total Members</h3>
                <p><?php echo $totalMembers; ?></p>
            </div>
        </div>

        <div class="info-box coaches-box">
            <i class="fas fa-user-tie"></i>
            <div class="info-text">
                <h3>Total Coaches</h3>
                <p><?php echo $totalCoaches; ?></p>
            </div>
        </div>
    </div>

    <!-- Second row of boxes -->
    <div class="secondboxes">
        <div class="info-box products-box">
            <i class="fas fa-shopping-cart"></i>
            <div class="info-text">
                <h3>Total Products</h3>
                <p><?php echo $totalProducts; ?></p>
            </div>
        </div>

        <div class="info-box sections-box">
            <i class="fas fa-layer-group"></i>
            <div class="info-text">
                <h3>Total Sections</h3>
                <p><?php echo $totalSections; ?></p>
            </div>
        </div>
    </div>

    <!-- Dashboard chart and table -->
    <div id="dashboard">
        <canvas id="gymGainsChart" style="max-width:700px;height:260px"></canvas>

        <table class="datatable">
            <?php echo $dashboardresult; ?>
        </table>
    </div>
</div>


<!-- CHART SCRIPT -->
<script>
const gainData = <?php echo json_encode($gainsByMonth); ?>;

const ctx = document.getElementById('gymGainsChart');
if (ctx) {
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: [
                "Jan","Feb","Mar","Apr","May","Jun",
                "Jul","Aug","Sep","Oct","Nov","Dec"
            ],
            datasets: [{
                label: "Gym Gains ($)",
                data: gainData,
                borderWidth: 3,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}

</script>


</body>
</html>
