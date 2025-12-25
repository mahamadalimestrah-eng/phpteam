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
$currentSection = "products";

// ===== HANDLE INSERT =====
if (isset($_POST["save"]) && $currentSection === 'products') {
    $producttype = trim($_POST['producttype'] ?? '');
    $productprice = trim($_POST['productprice'] ?? 0);
    $productquantity = trim($_POST['productquantity'] ?? 0);
    $productimg = $_FILES["productimg"] ?? null;

    $image_name = "";
    if ($productimg && $productimg['tmp_name']) {
        $image_name = basename($productimg['name']);
        move_uploaded_file($productimg['tmp_name'], "gymimage/" . $image_name);
    }

    $stmt = $conn->prepare("INSERT INTO product (Admin_id, type, price, quantity, product_img) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isdds", $adminid, $producttype, $productprice, $productquantity, $image_name);
    $stmt->execute();
    $stmt->close();

    header("Location: productsection.php"); exit();
}

// ===== SEARCH PRODUCTS =====
$productsResult = displayall('product', $adminid);
if (isset($_POST["searchbtn"])) {
    $search = trim($_POST['searchfield'] ?? '');
    $searchEscaped = mysqli_real_escape_string($conn, $search);
    $condition = "WHERE t.Admin_id='$adminid'";
    if (!empty($searchEscaped)) {
        $condition .= " AND (type LIKE '%$searchEscaped%')";
    }
    $productsResult = Search('product', $condition);
}
if (isset($_POST["delete"])) {
    $result = $_POST["delete"];
    $condition = "product_id='$result'";

    if (delete('product', $condition)) {
        $_SESSION['toast'] = [
            'type' => 'success',
            'message' => 'product deleted successfully!'
        ];
    } else {
        $_SESSION['toast'] = [
            'type' => 'error',
            'message' => 'Failed to delete product!'
        ];
    }

    header("Location: productsection.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Product Section</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script>
function openModal() {
    const modal = document.getElementById("addproduct");
    if (modal) {
        modal.classList.add("modal-show");
        document.getElementById("modalTitle3").innerText = "Add New Product";
    }
}
function closeModal() {
    const modal = document.getElementById("addproduct");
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
        <input type="hidden" name="currentSection" value="products">
        <input type="search" class="search" name="searchfield" placeholder="Search products...">
        <input type="submit" name="searchbtn" class="btnsearch" value="Search">
    </form>
    <h1 id="title">Products</h1>
    <!-- ADD BUTTON -->
    <button class="modal-btn" onclick="openModal()">+ Add New</button>

    <!-- PRODUCTS GRID -->
    <div id="productsSection">
        <?php echo $productsResult; ?>
    </div>

    <!-- ADD PRODUCT MODAL -->
    <div id="addproduct">
        <div class="modalBox">
            <div class="close">
                <h2 id="modalTitle3"></h2>
                <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="currentSection" value="products">

                <input type="text" name="producttype" class="in" placeholder="Type" required>
                <input type="number" name="productprice" class="in" placeholder="Price" required>
                <input type="number" name="productquantity" class="in" placeholder="Quantity" required>
                <input class="in" type="file" name="productimg" placeholder="Select Image" required>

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
