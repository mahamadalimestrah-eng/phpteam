<?php
session_start();
include "../connect.php";
include "AdminFunctions.php";

if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit();
}

$adminid = $_SESSION["user_id"];
$adminusername = $_SESSION["username"];
$currentSection = "coaches";

// ===== HANDLE INSERT =====
if (isset($_POST["save"])) {
    $coachfname = trim($_POST['coachfname'] ?? '');
    $coachlname = trim($_POST['coachlname'] ?? '');
    $coachage = trim($_POST['coachage'] ?? '');
    $coachgender = trim($_POST['coachgender'] ?? '');
    $coachsalary = trim($_POST['coachsalary'] ?? 0);
    $coachsection = trim($_POST['coachsection'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $trainingdays = trim($_POST['trainingdays'] ?? '');
    $coachphone = trim($_POST['coachphone'] ?? '');
    $coachlock = trim($_POST['coachlock'] ?? 0);
    $coachlimitnb = trim($_POST['coachlimitnb'] ?? 0);
    $coachUsername = trim($_POST['coachusername'] ?? '');
    $coachPassword = trim($_POST['coachpassword'] ?? '');

    if (!validateInput('name', $coachfname) || !validateInput('name', $coachlname) || !validateInput('age', $coachage) || !validateInput('phone', $coachphone)) {
        $_SESSION['error'] = "Invalid coach data!";
        header("Location: coachsection.php"); exit();
    }

    // SECTION ID
    $secid = null;
    $stmt = $conn->prepare("SELECT section_id FROM section WHERE sectype=? AND Admin_id=?");
    $stmt->bind_param("si", $coachsection, $adminid);
    $stmt->execute();
    $stmt->bind_result($secidTemp);
    if ($stmt->fetch()) $secid = $secidTemp;
    $stmt->close();

    // LOCKER CHECK
    $stmt = $conn->prepare("SELECT 1 FROM coach WHERE locknb=? AND Admin_id=?");
    $stmt->bind_param("ii", $coachlock, $adminid);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
          $_SESSION['toast'] = [
            'type' => 'error',
            'message' => "Locker # '$coachlock' already taken!"
        ];
         header("Location: coachsection.php"); 
         exit();
         }
    $stmt->close();

    // USERNAME CHECK
    $stmt = $conn->prepare("SELECT 1 FROM users WHERE username=? AND Admin_id=?");
    $stmt->bind_param("si", $coachUsername, $adminid);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {  
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'this username is already exist choose another one'
        ];
     header("Location: coachsection.php"); 
     exit();
     }
    $stmt->close();

    // INSERT COACH
    $stmt = $conn->prepare("INSERT INTO coach (Admin_id, fname, lname, age, gender, salary, section_id, experience, trainingdays, phonenb, locknb, limitnb) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issississsii", $adminid, $coachfname, $coachlname, $coachage, $coachgender, $coachsalary, $secid, $experience, $trainingdays, $coachphone, $coachlock, $coachlimitnb);
    $stmt->execute();
    $new_cid = $stmt->insert_id;
    $stmt->close();

    // INSERT INTO USERS
    $stmt = $conn->prepare("INSERT INTO users (cid, username, password, role) VALUES (?, ?, ?, 1)");
    $stmt->bind_param("iss", $new_cid, $coachUsername, $coachPassword);
    $stmt->execute();
    $stmt->close();

    header("Location: coachsection.php"); exit();
}

// ===== SEARCH COACHES =====
$where = trim($_POST['searchfield'] ?? '');
$coachesResult = displayall('coach', $adminid);
if (isset($_POST["searchbtn"])) {
    $whereEscaped = mysqli_real_escape_string($conn, $where);
    $condition = "WHERE t.Admin_id='$adminid'";  // <-- add t. prefix
    if (!empty($whereEscaped)) {
        $condition .= " AND (t.fname LIKE '%$whereEscaped%' OR t.lname LIKE '%$whereEscaped%')";
    }
    $coachesResult = Search('coach', $condition);
}
if (isset($_POST["delete"])) {
    $result = $_POST["delete"];
    $condition = "cid='$result'";

    if (delete('coach', $condition)) {
        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'coach deleted successfully!'
        ];
    } else {
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Failed to delete coach!'
        ];
    }

    header("Location: coachsection.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Coach Section</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
function openModal() {
    const modal = document.getElementById("addcoach");
    if (modal) {
        modal.classList.add("modal-show");
        document.getElementById("modalTitle2").innerText = "Add New Coach";
    }
}
function closeModal() {
    const modal = document.getElementById("addcoach");
    if (modal) modal.classList.remove("modal-show");
}
function showToast(type, message) {
    const toast = document.getElementById("toast");
    const title = document.querySelector(".toast-title");
    const msg = document.querySelector(".toast-message");

    if (type === "success") {
        toast.style.background = "linear-gradient(135deg, #2ecc71, #27ae60)";
        title.innerText = "Success";
    } else if (type === "error") {
        toast.style.background = "linear-gradient(135deg, #e74c3c, #c0392b)";
        title.innerText = "Error";
    }

    msg.innerText = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 4000);
}
</script>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div id="sidebar">
    <h2 id="titledashboard"><i class="fas fa-dumbbell"></i> GYM ADMIN</h2>
    <a href="admindashboard.php" class="nav-btn active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="membersection.php" class="nav-btn"><i class="fas fa-users"></i> Members</a>
    <a href="coachsection.php" class="nav-btn"> <i class="fas fa-user-tie"></i> Coaches</a>
    <a href="productsection.php" class="nav-btn"><i class="fas fa-shopping-cart"></i> Products</a>
    <a href="section.php" class="nav-btn"><i class="fas fa-layer-group"></i> Sections</a>
    <a href="../logout.php" class="nav-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<!-- ===== MAIN CONTENT ===== -->
<div id="main">

    <!-- SEARCH -->
    <form method="post">
        <input type="hidden" name="currentSection" value="coaches">
        <input type="search" class="search" name="searchfield" placeholder="Search coaches...">
        <input type="submit" name="searchbtn" class="btnsearch" value="Search">
    </form>

    <h1 id="title">Coaches</h1>

    <!-- ADD BUTTON -->
    <button class="modal-btn" onclick="openModal()">+ Add New</button>

    <!-- COACHES TABLE -->
      <table class="datatable">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Rate</th>
            <th>Salary</th>
            <th>Experience</th>
            <th>Phone</th>
            <th>Locker</th>
            <th>RianingDays</th>
            <th colspan="2">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php echo $coachesResult; ?>
    </tbody>
</table>


    <!-- ADD COACH MODAL -->
    <div id="addcoach">
        <div class="modalBox">
            <div class="close">
                <h2 id="modalTitle2"></h2>
                <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
            </div>
            <form method="post">
                <input type="hidden" name="currentSection" value="coaches">

                <input class="in" name="coachfname" placeholder="First Name" required>
                <input class="in" name="coachlname" placeholder="Last Name" required>
                <input class="in" type="number" name="coachage" placeholder="Age" required>

                <label>Gender</label>
                <div style="color:white">
                    <input type="radio" name="coachgender" value="Male" required> Male
                    <input type="radio" name="coachgender" value="Female"> Female
                </div>

                <select class="in" name="coachsection" required>
                    <option>-- Select Section --</option>
                    <?php
                    $q = mysqli_query($conn, "SELECT sectype FROM section WHERE Admin_id='$adminid'");
                    while ($r = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$r['sectype']}'>{$r['sectype']}</option>";
                    }
                    ?>
                </select>

                <input class="in" type="number" name="coachsalary" placeholder="Salary">
                <input class="in" type="text" name="trainingdays" placeholder="Training Days">
                <input class="in" type="text" name="experience" placeholder="Experience">
                <input class="in" type="number" name="coachlock" placeholder="Locker #">
                <input class="in" type="text" name="coachphone" placeholder="Phone">
                <input class="in" type="number" name="coachlimitnb" placeholder="Limit #">
                <input class="in" type="text" name="coachusername" placeholder="Username">
                <input class="in" type="text" name="coachpassword" placeholder="Password">

                <button type="submit" name="save" class="modal-href">Save</button>
            </form>
        </div>
    </div>

</div>
<div id="toast" class="toast">
    <div class="toast-content">
        <p class="toast-title">Success</p>
        <p class="toast-message">Member added successfully!</p>
    </div>
    <span class="toast-close" onclick="hideToast()">×</span>
</div>
<?php if (isset($_SESSION['toast'])): ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
    showToast(
        "<?= $_SESSION['toast']['type'] ?>",
        "<?= $_SESSION['toast']['message'] ?>"
    );
});
</script>
<?php unset($_SESSION['toast']); endif; ?>
</body>
</html>
