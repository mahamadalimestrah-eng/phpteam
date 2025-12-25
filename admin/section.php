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
$currentSection = "sections";

// ===== HANDLE INSERT =====
if (isset($_POST["save"]) && $currentSection === 'sections') {
    $sectiontype = trim($_POST['sectype'] ?? '');
    $sectionprice = trim($_POST['secprice'] ?? 0);
    $sectioncourse = trim($_POST['seccourse'] ?? '');
    $sessiontime = trim($_POST['sessiontime'] ?? '');
    $sessionday = trim($_POST['sessionday'] ?? '');

    $stmt = $conn->prepare("INSERT INTO section (Admin_id, sectype, secprice, coursetype, sessiontime, sessiondate) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isisss", $adminid, $sectiontype, $sectionprice, $sectioncourse, $sessiontime, $sessionday);
    $stmt->execute();
    $stmt->close();

    header("Location: ".$_SERVER['PHP_SELF']); exit();
}

// ===== SEARCH SECTIONS =====
$sectionsResult = displayall('section', $adminid);
if (isset($_POST["searchbtn"])) {
    $search = trim($_POST['searchfield'] ?? '');
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $condition = "WHERE t.Admin_id='$adminid'";
    if (!empty($searchEscaped)) {
        $condition .= " AND (sectype LIKE '%$searchEscaped%' OR coursetype LIKE '%$searchEscaped%')";
    }
    $sectionsResult = Search('section', $condition);
}
if (isset($_POST["delete"])) {
    $result = $_POST["delete"];
    $condition = "section_id='$result'";

    if (delete('section', $condition)) {
        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'section deleted successfully!'
        ];
    } else {
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Failed to delete section!'
        ];
    }

    header("Location: section.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sections</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
function openModal() {
    const modal = document.getElementById("addsection");
    if (modal) {
        modal.classList.add("modal-show");
        document.getElementById("modalTitle4").innerText = "Add New Section";
    }
}
function closeModal() {
    const modal = document.getElementById("addsection");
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

    

    <!-- SEARCH BAR -->
    <form method="post">
        <input type="hidden" name="currentSection" value="sections">
        <input type="search" class="search" name="searchfield" placeholder="Search sections...">
        <input type="submit" name="searchbtn" class="btnsearch" value="Search">
    </form>
<h1 id="title">Sections</h1>
    <!-- ADD BUTTON -->
    <button class="modal-btn" onclick="openModal()">+ Add New</button>

    <!-- SECTIONS GRID -->
    <div id="sectionSection">
        <?= $sectionsResult ?>
    </div>

    <!-- ADD SECTION MODAL -->
    <div id="addsection">
        <div class="modalBox">
            <div class="close">
                <h2 id="modalTitle4"></h2>
                <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
            </div>
            <form method="post">
                <input type="hidden" name="currentSection" value="sections">

                <input class="in" type="text" name="sectype" placeholder="Section Type" required>
                <input class="in" type="number" name="secprice" placeholder="Price" required>
                <input class="in" type="text" name="seccourse" placeholder="Course Type" required>
                <input class="in" type="text" name="sessiontime" placeholder="Session Time" required>
                <input class="in" type="text" name="sessionday" placeholder="Session Day" required>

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
