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
$currentSection = "members";

// ===== HANDLE INSERT =====
if (isset($_POST["save"]) && $currentSection === 'members') {
    $memberfname = trim($_POST['memberfname'] ?? '');
    $memberlname = trim($_POST['memberlname'] ?? '');
    $memberage = trim($_POST['memberage'] ?? '');
    $membergender = trim($_POST['membergender'] ?? '');
    $membercoach = trim($_POST['coachofmember'] ?? '');
    $membersubdate = trim($_POST['sub_date'] ?? '');
    $memberenddate = trim($_POST['end_date'] ?? '');
    $membersection = trim($_POST['membersection'] ?? '');
    $memberweight = trim($_POST['memberweight'] ?? 0);
    $memberheight = trim($_POST['memberheight'] ?? 0);
    $memberlock = trim($_POST['memberlock'] ?? '');
    $memberphone = trim($_POST['memberphone'] ?? '');

    // VALIDATION (simple example)
    if (!validateInput('name', $memberfname) || !validateInput('name', $memberlname) ||
        !validateInput('age', $memberage) || !validateInput('phone', $memberphone)) {
        $_SESSION['error'] = "Invalid member data!";
        header("Location: membersection.php"); exit();
    }

    // COACH ID
    $coachid = null;
    if ($membercoach !== '--select--') {
        $stmt = $conn->prepare("SELECT cid, limitnb FROM coach WHERE fname=? AND Admin_id=?");
        $stmt->bind_param("si", $membercoach, $adminid);
        $stmt->execute();
        $stmt->bind_result($coachidTemp, $limitnb);
        if ($stmt->fetch()) {
            if ($limitnb <= 0) {
                $_SESSION['error'] = "Coach $membercoach has reached limit!";
                header("Location: membersection.php"); exit();
            }
            $coachid = $coachidTemp;
        }
        $stmt->close();
    }

    // SECTION ID
    $secid = null;
    $stmt = $conn->prepare("SELECT section_id FROM section WHERE sectype=? AND Admin_id=?");
    $stmt->bind_param("si", $membersection, $adminid);
    $stmt->execute();
    $stmt->bind_result($secidTemp);
    if ($stmt->fetch()) $secid = $secidTemp;
    $stmt->close();

    // LOCKER CHECK
    $stmt = $conn->prepare("SELECT 1 FROM member WHERE locknb=? AND Admin_id=?");
    $stmt->bind_param("si", $memberlock, $adminid);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) { 
    $_SESSION['toast'] = [
            'type' => 'error',
            'message' => "Locker # '$memberlock' already taken!"
        ];
     header("Location: membersection.php"); 
     exit(); 
    }
    $stmt->close();

    // INSERT MEMBER
    $stmt = $conn->prepare("INSERT INTO member (fname,lname,age,gender,cid,sub_date,end_date,section_id,Admin_id,weight,height,locknb,phonenb)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiissiiidds", $memberfname, $memberlname, $memberage, $membergender, $coachid, $membersubdate, $memberenddate, $secid, $adminid, $memberweight, $memberheight, $memberlock, $memberphone);
if ($stmt->execute()) {
    $_SESSION['toast'] = [
        'type' => 'success',
        'message' => 'Member added successfully!'
    ];
} else {
    $_SESSION['toast'] = [
        'type' => 'error',
        'message' => 'Failed to add member!'
    ];
}

    $stmt->close();
 
    // DECREASE COACH LIMIT
    if ($coachid) {
        $stmt = $conn->prepare("UPDATE coach SET limitnb = limitnb - 1 WHERE cid=?");
        $stmt->bind_param("i", $coachid);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: membersection.php");
    exit();
}

// ===== SEARCH MEMBERS =====
$where = trim($_POST['searchfield'] ?? '');
$membersResult = displayall('member', $adminid);
if (isset($_POST["searchbtn"])) {
    $whereEscaped = mysqli_real_escape_string($conn, $where);
    $condition = "WHERE a.Admin_id='$adminid'";
    if (!empty($whereEscaped)) {
        $condition .= " AND (t.fname LIKE '%$whereEscaped%' OR t.lname LIKE '%$whereEscaped%' OR c.fname LIKE '%$whereEscaped%')";
    }
    $membersResult = Search('member', $condition);
}
if (isset($_POST["delete"])) {
    $result = $_POST["delete"];
    $condition = "mid='$result'";

    if (delete('member', $condition)) {
        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'Member deleted successfully!'
        ];
    } else {
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Failed to delete member!'
        ];
    }

    header("Location: membersection.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Member Section</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<script>
function openModal() {
    const modal = document.getElementById("addmember");
    if (modal) {
        modal.classList.add("modal-show");
        document.getElementById("modalTitle1").innerText = "Add New Member";
    }
}
function closeModal() {
    const modal = document.getElementById("addmember");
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
        <input type="hidden" name="currentSection" value="members">
        <input type="search" class="search" name="searchfield" placeholder="Search members...">
        <input type="submit" name="searchbtn" class="btnsearch" value="Search">
    </form>
 <h1 id="title">Members</h1>
    <!-- ADD BUTTON -->
    <button class="modal-btn" onclick="openModal()">+ Add New</button>

    <!-- MEMBERS TABLE -->
   <table class="datatable">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Sub Date</th>
            <th>End Date</th>
            <th>Weight</th>
            <th>Height</th>
            <th>Locker</th>
            <th>Phone</th>
            <th>Coach Name</th>
            <th colspan="2">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php echo $membersResult; ?>
    </tbody>
</table>


    <!-- ADD MEMBER MODAL -->
    <div id="addmember">
        <div class="modalBox">
            <div class="close">
                <h2 id="modalTitle1"></h2>
                <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
            </div>
            <form method="post">
                <input type="hidden" name="currentSection" value="members">

                <input class="in" name="memberfname" placeholder="First Name" required>
                <input class="in" name="memberlname" placeholder="Last Name" required>
                <input class="in" name="memberage" placeholder="Age" required>

                <label>Gender</label>
                <div style="color:white">
                    <input type="radio" name="membergender" value="Male" required> Male
                    <input type="radio" name="membergender" value="Female"> Female
                </div>

                <select class="in" name="coachofmember">
                    <option value="--select--">-- Select Coach --</option>
                    <?php
                    $q = mysqli_query($conn, "SELECT fname FROM coach WHERE Admin_id='$adminid'");
                    while ($r = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$r['fname']}'>{$r['fname']}</option>";
                    }
                    ?>
                </select>

                <input class="in" type="date" name="sub_date" required>
                <input class="in" type="date" name="end_date" required>

                <select class="in" name="membersection" required>
                    <option>-- Select Section --</option>
                    <?php
                    $q = mysqli_query($conn, "SELECT sectype FROM section WHERE Admin_id='$adminid'");
                    while ($r = mysqli_fetch_assoc($q)) {
                        echo "<option value='{$r['sectype']}'>{$r['sectype']}</option>";
                    }
                    ?>
                </select>

                <input class="in" name="memberweight" placeholder="Weight">
                <input class="in" name="memberheight" placeholder="Height">
                <input class="in" name="memberlock" placeholder="Locker #">
                <input class="in" name="memberphone" placeholder="Phone">

                <button type="submit" class="modal-href" name="save">Save</button>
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
