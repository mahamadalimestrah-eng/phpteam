<?php
session_start();
include "connect.php";
include 'AdminFunctions.php';

if($_SESSION["login"] != true){
    header("Location:login.php");
    exit();
}

$adminusername = $_SESSION['username'] ?? '';
$query1 = "SELECT * FROM admin WHERE username='$adminusername'";
$sql1 = mysqli_query($conn, $query1);
if($row1 = mysqli_fetch_assoc($sql1)){
    $adminid = $row1["Admin_id"];
}

$where = trim($_POST['searchfield'] ?? '');
$currentSection = $_POST['currentSection'] ?? 'dashboard';
$membersResult='';
$coachesResult='';
$productsResult='';
$sectionResult='';

// ===== FIX: Load products and sections automatically on page load =====
$productsResult = displayall('product', $adminid);
$sectionResult = displayall('section', $adminid);
$membersResult = displayall('member', $adminid);
$coachesResult = displayall('coach', $adminid);
$dashboardresult = displaysales($adminid);
$gainmonth = getMonthlyGain($adminid);
$gainsByMonth = [];
for ($m = 1; $m <= 12; $m++) {
    $monthKey = sprintf("2025-%02d", $m); // Adjust year dynamically if needed
   $gainsByMonth[] = $gainmonth[$monthKey] ?? 0; // 0 if no sales
}

// =====================================================================
$result='';
// Handle search
//search
if(isset($_POST["searchbtn"])){
    $condition = " WHERE a.Admin_id='$adminid'";
    switch($currentSection){
        case 'members':
            if(!empty($where)) $condition .= " AND t.fname LIKE '%$where%'";
            $membersResult = Search('member', $condition);
            break;

        case 'coaches':
            if(!empty($where)) $condition .= " AND t.fname LIKE '%$where%'";
            $coachesResult = Search('coach', $condition);
            break;

        case 'products':
            if(!empty($where)) $condition .= " AND t.type LIKE '%$where%'";
            $productsResult = Search('product', $condition);
            break;

        case 'section':
            if(!empty($where)) $condition .= " AND t.sectype LIKE '%$where%'";
            $sectionResult = Search('section', $condition);
            break;
    }
}
//insert section
if(isset($_POST["save"]) && $currentSection === 'members'){
    $memberfname = trim($_POST['memberfname'] ?? ''); 
    $memberlname = trim($_POST['memberlname'] ?? ''); 
    $memberage = trim($_POST['memberage'] ?? ''); 
    $membergender = trim($_POST['membergender'] ?? ''); 
    $membercoach = trim($_POST['coachofmember'] ?? ''); 
    $membersubscription = trim($_POST['membersubscription'] ?? ''); 
    $membersection = trim($_POST['membersection'] ?? ''); 
    $memberweight = trim($_POST['memberweight'] ?? ''); 
    $memberheight = trim($_POST['memberheight'] ?? ''); 
    $memberlock = trim($_POST['memberlock'] ?? ''); 
    $memberphone = trim($_POST['memberphone'] ?? ''); 
    $membersubdate = trim($_POST['sub_date'] ?? ''); 
    $memberenddate = trim($_POST['end_date'] ?? ''); 
    $coachid = null;
    $coachquery="SELECT cid FROM coach WHERE fname='$membercoach'";
    $coachidresult=mysqli_query($conn,$coachquery);
    if($row5=mysqli_fetch_assoc($coachidresult)){
        $coachid=$row5["cid"];
    }
    $secid=null;
    $sectionquery="SELECT section_id FROM section WHERE sectype='$membersection'";
    $secidresult=mysqli_query($conn,$sectionquery);
    if($row6=mysqli_fetch_assoc($secidresult)){
        $secid=$row6["section_id"];
    }
    $checkQuery = "SELECT * FROM member WHERE locknb='$memberlock' AND Admin_id='$adminid'"; 
    $checkResult = mysqli_query($conn, $checkQuery); 
    if(mysqli_num_rows($checkResult) > 0){ 
        $_SESSION['error'] = "Locker # $memberlock is already taken.";
header("Location: ".$_SERVER['PHP_SELF']);
exit();

    } else { 
      $condition = "(fname, lname, age, gender, cid, sub_date, end_date, section_id, Admin_id, weight, height, locknb, phonenb) VALUES('$memberfname','$memberlname',$memberage,'$membergender',$coachid,'$membersubdate','$memberenddate',$secid,$adminid,$memberweight,$memberheight,$memberlock,'$memberphone')";

        insert('member', $condition);
         header("Location: ".$_SERVER['PHP_SELF']);
    exit();
    }
}

if(isset($_POST["save"]) && $currentSection === 'coaches'){
    $coachfname = trim($_POST['coachfname'] ?? ''); 
    $coachlname = trim($_POST['coachlname'] ?? ''); 
    $coachage = trim($_POST['coachage'] ?? ''); 
    $coachgender = trim($_POST['coachgender'] ?? ''); 
    $coachsalary = trim($_POST['coachsalary'] ?? ''); 
    $coachsection = trim($_POST['coachsection'] ?? ''); 
    $experince = trim($_POST['experience'] ?? ''); 
    $trainingdays = trim($_POST['traningdays'] ?? ''); 
    $coachphone = trim($_POST['coachphone'] ?? ''); 
    $coachlock = trim($_POST['coachlock'] ?? ''); 
    $coachlimitnb = trim($_POST['coachlimitnb'] ?? ''); 
    $coachUsername = trim($_POST['coachusername'] ?? ''); 
    $coachPassword = trim($_POST['coachpassword'] ?? '');
     $secid=null;
    $sectionquery="SELECT section_id FROM section WHERE sectype='$coachsection'";
    $secidresult=mysqli_query($conn,$sectionquery);
    if($row6=mysqli_fetch_assoc($secidresult)){
        $secid=$row6["section_id"];
    }
    $checkcoachQuery = "SELECT * FROM coach WHERE locknb='$coachlock' AND Admin_id='$adminid'"; 
    $checkcoachlockResult = mysqli_query($conn, $checkcoachQuery); 
    $checkusername = "SELECT * FROM coach WHERE username='$coachUsername' AND Admin_id='$adminid'";
    $checkusernameresult = mysqli_query($conn,$checkusername);
    if(mysqli_num_rows($checkcoachlockResult) > 0){ 
       $_SESSION['error'] = "Locker # $memberlock is already taken.";
header("Location: ".$_SERVER['PHP_SELF']);
exit();

    }
    else if(mysqli_num_rows($checkusernameresult)>0){
        $_SESSION['error'] = "Username $coachUsername is already taken.";
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();

    }
    else { 
      $condition = "(Admin_id, fname, lname, age, gender, salary, section_id, experience, trainingdays, phonenb, locknb, limitnb,username,password) VALUES($adminid,'$coachfname','$coachlname','$coachage','$coachgender',$coachsalary,$secid,'$experince','$trainingdays','$coachphone',$coachlock,$coachlimitnb,'$coachUsername','$coachPassword')";

         insert('coach', $condition);
         header("Location: ".$_SERVER['PHP_SELF']);
         exit();
    }
}

if(isset($_POST["save"]) && $currentSection === 'products'){
    $producttype     = trim($_POST['producttype'] ?? '');
    $productprice    = trim($_POST['productprice'] ?? '');
    $productquantity = trim($_POST['productquantity'] ?? '');

    // IMAGE
    $insertimage = $_FILES["productimg"]["tmp_name"];
    $image_name  = $_FILES["productimg"]["name"];

    $folder = "gymimage/" . $image_name;
    move_uploaded_file($insertimage, $folder);

    $condition = "(Admin_id, type, price, quantity, product_img)
                  VALUES ($adminid, '$producttype', $productprice, $productquantity, '$image_name')";

    insert('product', $condition);
     header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
if(isset($_POST["save"]) && $currentSection === 'sections'){
    $sectiontype     = trim($_POST['sectype'] ?? '');
    $sectionprice    = trim($_POST['secprice'] ?? '');
    $sectioncourse = trim($_POST['seccourse'] ?? '');
    $sessionday = trim($_POST['sessiontime'] ?? '');
    $sessiontime  = trim($_POST['sessionday'] ?? '');

    $condition = "(Admin_id, sectype, secprice, coursetype, sessiontime,sessiondate)
                  VALUES ($adminid, '$sectiontype', $sectionprice,'$sectioncourse', '$sessiontime', '$sessionday')";

    insert('section', $condition);
     header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
// delete
if(isset($_POST["delete"])){
    switch($currentSection){
    case 'members':
        $result=$_POST["delete"];
        $condition = "mid='$result'";
        delete('member',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'coaches':
        $result=$_POST["delete"];
        $condition = "cid='$result'";
        delete('coach',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'products':
        $result=$_POST["delete"];
        $condition = "product_id='$result'";
        delete('product',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'section':
          $result=$_POST["delete"];
        $condition = "section_id='$result'";
        delete('section',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
        break;
    case 'dashboard':
          $result=$_POST["delete"];
        $condition = "sale_id='$result'";
        delete('sales',$condition);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
}
}
if(isset($_POST["sell"])){
    $id = $_POST["sell"];
    sell($id,$adminid);
      header("Location: ".$_SERVER['PHP_SELF']);
        exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Gym Admin Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">    
<link rel="stylesheet" href="admin.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Define currentSection globally
window.currentSection = "<?php echo $currentSection; ?>";

window.changeSection = function(sec){
    window.currentSection = sec;

    // Update title and search
    const title = document.getElementById("title");
    if(title) title.innerText = sec.charAt(0).toUpperCase() + sec.slice(1);
    const searchinput = document.getElementById("searchinput");
    const submitsearch = document.getElementById("submitsearch");
    if(searchinput) searchinput.placeholder = "Search For " + sec.charAt(0).toUpperCase() + sec.slice(1) + "...";
    const currentsectionInput = document.getElementById("currentSectionInput");
    if(currentsectionInput) currentsectionInput.value = sec;

    // Hide all sections
    ['dashboard','membersSection','coachesSection','productsSection','sectionSection'].forEach(id=>{
        const el = document.getElementById(id);
        if(el) el.style.display = 'none';
    });

    // Show selected section
    if(sec === 'dashboard'){
        const dashboard = document.getElementById('dashboard');
        searchinput.style.display = "none";
        submitsearch.style.display = "none";
        if(dashboard) dashboard.style.display = 'flex';
    } else {
        const sectionEl = document.getElementById(sec + 'Section');
        if(sectionEl) sectionEl.style.display = 'flex';
         searchinput.style.display = "inline-flex";
        submitsearch.style.display = "inline-flex";
    }

    // Add New button
const addbutton = document.getElementById("addbutton");
if(addbutton){
    if(sec === 'dashboard'){
        addbutton.style.display = 'none';
        addbutton.onclick = null;
    } else {
        addbutton.style.display = 'inline-flex';
        addbutton.onclick = function() {
            openModal(sec);
        };
    }
}
}


window.openModal = function(section){
    const modals = {
        'members': document.getElementById("addmember"),
        'coaches': document.getElementById("addcoach"),
        'products': document.getElementById("addproduct"),
        'section': document.getElementById("addsection"),
        'logout': document.getElementById("logout")
    };
    Object.values(modals).forEach(modal => { if(modal) modal.classList.remove('modal-show'); });
    if(modals[section]) modals[section].classList.add('modal-show');

    const titles = {
        'members':'modalTitle1',
        'coaches':'modalTitle2',
        'products':'modalTitle3',
        'section':'modalTitle4'
    };
    if(titles[section]){
        const titleEl = document.getElementById(titles[section]);
        if(titleEl) titleEl.innerText = "Add to " + section;
    }
};

window.closeModal = function(){
    ['addmember','addcoach','addproduct','addsection','logout'].forEach(id=>{
        const modal = document.getElementById(id);
        if(modal) modal.classList.remove('modal-show');
    });
};

window.addEventListener('DOMContentLoaded', function() {
    changeSection(window.currentSection);
});
</script>
</head>
<body>
<div id="sidebar">
    <h2 id="titledashboard">GYM ADMIN</h2>
    <p>Username:<?php echo $adminusername; ?></p>
    <button class="nav-btn" onclick="changeSection('dashboard')">Dashboard</button>
    <button class="nav-btn" onclick="changeSection('members')">Members</button>
    <button class="nav-btn" onclick="changeSection('coaches')">Coaches</button>
    <button class="nav-btn" onclick="changeSection('products')">Products</button>
    <button class="nav-btn" onclick="changeSection('section')">Section</button>
    <button class="nav-btn" onclick="openModal('logout')">Logout</button>
</div>

<div id="main">
<div id="topBar">
<form action="" method="post">
    <input type="hidden" name="currentSection" id="currentSectionInput" value="<?php echo $currentSection; ?>">
    <input type="search" class="search" id="searchinput" name="searchfield" placeholder="Search...">
    <input type="submit" class="btnsearch" id="submitsearch" name="searchbtn" value="Search">
</form>

</div>

<h1 id="title">Dashboard</h1>
<button class="modal-btn" id="addbutton">+ Add New</button>


<div id="dashboard">
<canvas id="gymGainsChart" style="width:100%; max-width:600px;height:200px"></canvas>
<table class="datatable"><?php echo $dashboardresult ?></table>
</div>

<div id="membersSection">
    <div class="info">
    <h3>Fname</h3>
    <h3>Lname</h3>
    <h3>Age</h3>
    <h3>Gender</h3>
    <h3>sub-date</h3>
    <h3>end-date</h3>
    <h3>Weight</h3>
    <h3>Height</h3>
    <h3>Locknb #</h3>
    <h3>Phonenb</h3>
    </div>
    <?php echo $result && $currentSection==='members' ? $result : $membersResult; ?>
</div>

<div id="coachesSection" style="display:none">
        <div class="info">
    <h3>Fname</h3>
    <h3>Lname</h3>
    <h3>Age</h3>
    <h3>Gender</h3>
    <h3>Rate</h3>
    <h3>Salary</h3>
    <h3>Experience</h3>
    <h3>Phonenb</h3>
    <h3>Locknb #</h3>
    <h3>Trianingdays</h3>
    </div>
    <?php echo $result && $currentSection==='coaches' ? $result : $coachesResult; ?>
</div>

<div id="productsSection" style="display:none">
    <?php echo $result && $currentSection==='products' ? $result : $productsResult; ?>
</div>

<div id="sectionSection" style="display:none">
    <?php echo $result && $currentSection==='section' ? $result : $sectionResult; ?>
</div>
<!-- Add Member Modal -->
<div id="addmember">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle1"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input type="hidden" name="currentSection" value="members">
        <input class="in" id="f1" name="memberfname" placeholder="Fname">
        <input class="in" id="f2" name="memberlname" placeholder="Lname">
        <input class="in" id="f3" name="memberage" placeholder="Age">
        <label style="margin-top:5px;">Gender:</label>
        <div style="color:#fff;">
            <input type="radio" name="membergender" value="Male"> Male
            <input type="radio" name="membergender" value="Female" style="margin-left:15px;"> Female
        </div>
        <select class="in" name="coachofmember">
            <option value="--select--">--select coach--</option>
            <?php
            $query2="SELECT * FROM coach WHERE Admin_id='$adminid'";
            $sql2=mysqli_query($conn,$query2);
            while($row2=mysqli_fetch_assoc($sql2)){
                echo "<option value='{$row2['fname']}'>{$row2['fname']}</option>";
            }
            ?>
        </select>
          <input class="in" type="date" name="sub_date" id="date1">
          <input class="in" type="date" name="end_date" id="date2">
          <select class="in" name="membersection">
            <option>--select Section--</option>
            
          <?php
             $query4="SELECT * FROM section WHERE Admin_id='$adminid'";
            $sql4=mysqli_query($conn,$query4);
            while($row4=mysqli_fetch_assoc($sql4)){
                echo "<option value='{$row4['sectype']}'>{$row4['sectype']}</option>";
            }
          ?>
        </select>
        <input class="in" placeholder="Weight" name="memberweight">
        <input class="in" placeholder="Height" name="memberheight">
        <input class="in" placeholder="Locker #" name="memberlock">
        <input class="in" placeholder="Phone" name="memberphone">
         <button type="submit" class="modal-href" name="save">Save</button>
        </form>
    </div>
</div>
<div id="addcoach">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle2"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input type="hidden" name="currentSection" value="coaches">
        <input type="text" class="in" name="coachfname" id="f1" placeholder="Fname">
        <input type="text" class="in" id="f2" name="coachlname" placeholder="Lname">
        <input type="number" class="in" id="f3" name="coachage" placeholder="Age">
        <label style="margin-top:5px;">Gender:</label>
        <div style="color:#fff;">
            <input type="radio" name="coachgender" value="Male"> Male
            <input type="radio" name="coachgender" value="Female" style="margin-left:15px;"> Female
        </div>
        <select class="in" name="coachsection">
            <option>--select Section--</option>
                 <?php
             $query4="SELECT * FROM section WHERE Admin_id='$adminid'";
            $sql4=mysqli_query($conn,$query4);
            while($row4=mysqli_fetch_assoc($sql4)){
                echo "<option value='{$row4['sectype']}'>{$row4['sectype']}</option>";
            }
          ?>
        </select>
        <input type="number" class="in" name="coachsalary" placeholder="Salary">
        <input type="text" class="in" name="traningdays" placeholder="Trainingdays">
        <input type="text" class="in" name="experience" placeholder="Experience">
        <input type="number" class="in" name="coachlock" placeholder="Locker #">
        <input type="text" class="in" name="coachphone" placeholder="Phone">
        <input type="number" class="in" name="coachlimitnb" placeholder="Limitnb">
        <input type="text" class="in" name="coachusername" placeholder="Username">
        <input type="text" class="in" name="coachpassword" placeholder="Password">
        <button type="submit" name="save" class="modal-href">Save</button>
        </form>
    </div>
</div>
<div id="addproduct">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle3"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="currentSection" value="products">
        <input type="text" name="producttype" class="in" id="f1" placeholder="Type" required>
        <input type="number" name="productprice" class="in" placeholder="Price" required>
        <input type="number" name="productquantity" class="in" placeholder="quantity" required>
        <input class="in" type="file" name="productimg" placeholder="Select image about the product" required>
        <button type="submit" class="modal-href" name="save" >Save</button>
        </form>
    </div>
</div>
<div id="addsection">
    <div id="modal" class="modalBox">
       <div class="close">
        <h2 id="modalTitle4"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input type="hidden" name="currentSection" value="sections">
        <input class="in" type="text" name="sectype" placeholder="sec Type">
        <input class="in" type="number" name="secprice" placeholder="sec price">
        <input class="in" type="text" name="seccourse" placeholder="course type">
        <input class="in" type="text" name="sessiontime" placeholder="sessiontime">
        <input class="in" type="text" name="sessionday" placeholder="sessiondate">
        <button type="submit" class="modal-href" name="save">Save</button>
        </form>
    </div>
</div>
<div id="logout">
 <div id="modal" class="modalBox">
        <h2>Are you sure to logout your account</h2>
        <a href="logout.php" class="modal-href">Yes</a>
        <a href="admindashboard.php" class="modal-href">No</a>
    </div>
</div>


<!-- Modals remain unchanged -->


<script>
// Chart
const gainChart = document.getElementById('gymGainsChart');
const gainData = <?php echo json_encode($gainsByMonth); ?>;//conver from php array to javascript array
if (gainChart) {
    new Chart(gainChart, {
        type: 'line',
        data: {
            labels: ["Jan","Feb","Mar","Apr","May","Jun","July","August","September","October","November","December"],
            datasets: [{
                label: "Gym Gains ($)",
                data: gainData,
                borderWidth: 3,
                tension: 0.3
            }]
        },
        options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
    });
}
</script>
</body>
<?php
if (isset($_SESSION['error'])) {
    echo "<script>alert('{$_SESSION['error']}');</script>";
    unset($_SESSION['error']);
}?>

</html>