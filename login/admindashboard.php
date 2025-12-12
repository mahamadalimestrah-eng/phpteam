<?php
session_start();
include "connect.php";
include 'AdminFunctions.php';
$result='';
if($_SESSION["login"]!=true){
    header("Location:login.php");
}
if(isset($_SESSION["username"])){
$adminusername=$_SESSION["username"];
}
$query1="SELECT * FROM admin WHERE username='$adminusername'";
$sql1=mysqli_query($conn,$query1);
if($row1=mysqli_fetch_assoc($sql1)){
    $adminid=$row1["Admin_id"];
}
 $where = $_POST['searchfield'] ?? '';
 $type='dashboard';
 $condition='';
if(isset($_POST["members"])){
     $type='member';
     $condition .=" WHERE fname LIKE '%$where%'";
}else if(isset($_POST["coaches"])){
     $type='coach';
     $condition .=" WHERE fname LIKE '%$where%'";
}else if(isset($_POST["products"])){
     $type='product';
     $condition .=" WHERE type LIKE '%$where%'";
}else if(isset($_POST["section"])){
     $type='section';
     $condition .=" WHERE `sec type` LIKE '%$where%'";
}
 if(isset($_POST["searchbtn"])){
    $result=Search($type,$condition);
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gym Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">    
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
   <link rel="stylesheet" href="admin.css">
</head>
<body onload="openSection('<?php echo $type;?>')">
<div id="sidebar">
    <h2 id="titledashboard">GYM ADMIN</h2>
    <button class="nav-btn" onclick="openSection('dashboard')">Dashboard</button>
    <button class="nav-btn" onclick="openSection('members')">Members</button>
    <button class="nav-btn" onclick="openSection('coaches')">Coaches</button>
    <button class="nav-btn" onclick="openSection('products')">Products</button>
    <button class="nav-btn" onclick="openSection('section')">Section</button>
    <button class="nav-btn" onclick="openSection('logout');openModal()">Logout</button>
</div>

<div id="main">
    <div id="topBar">
        <form action="" method="post">
       <input type="search" class="search" id="searchinput" name="searchfield" placeholder="Search..." />
        <input type="submit" class="btnsearch" name="searchbtn" value="Search">
        </form>
        <div id="account">
        <h2><?php echo "$adminusername";?></h2>
        <img src="gymimage/gym.jpg">
        </div>
    </div>

    <h1 id="title">Dashboard</h1>
    <button class="modal-btn" style="width:180px;margin-bottom:15px" id="addbutton" onclick="openModal()">+ Add New</button>
 <div id="dashboard">
<canvas id="gymGainsChart" style="width:100%; max-width:600px;height:200px"></canvas>
</div>
 <?php echo "<table id='dataTable'>$result</table>";?>
</div>
<div id="addmember">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle1"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input class="in" id="f1" placeholder="Fname">
        <input class="in" id="f2" placeholder="Lname">
        <input class="in" id="f3" placeholder="Age">
        <label style="margin-top:5px;">Gender:</label>
        <div style="color:#fff;">
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female" style="margin-left:15px;"> Female
        </div>
        <select class="in">
            <option value="--select--">--select--</option>
            <?php
            $query2="SELECT * FROM coach WHERE Admin_id='$adminid'";
            $sql2=mysqli_query($conn,$query2);
            while($row2=mysqli_fetch_assoc($sql2)){
                echo "<option value='{$row2['fname']}'>{$row2['fname']}</option>";
            }
            ?>
        </select>
        <select class="in" name="subscribe">
            <option>--select subscription--</option>
        </select>
          <select class="in" name="section">
            <option>--select Section--</option>
          <?php
             $query4="SELECT * FROM section";
            $sql4=mysqli_query($conn,$query4);
            while($row4=mysqli_fetch_assoc($sql4)){
                echo "<option value='{$row4['sec type']}'>{$row4['sec type']}</option>";
            }
          ?>
        </select>
        <input class="in" placeholder="Weight">
        <input class="in" placeholder="Height">
        <input class="in" placeholder="Locker #">
        <input class="in" placeholder="Phone">
        </form>
        <button class="modal-btn" onclick="closeModal()">Save</button>
    </div>
</div>
<div id="addcoach">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle2"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input class="in" id="f1" placeholder="Fname">
        <input class="in" id="f2" placeholder="Lname">
        <input class="in" id="f3" placeholder="Age">
        <label style="margin-top:5px;">Gender:</label>
        <div style="color:#fff;">
            <input type="radio" name="gender" value="Male"> Male
            <input type="radio" name="gender" value="Female" style="margin-left:15px;"> Female
        </div>
        <select class="in">
            <option>--select Section--</option>
            <option>Karate</option>
        </select>
        <input class="in" placeholder="Salary">
        <input class="in" placeholder="Trainingdays">
        <input class="in" placeholder="Locker #">
        <input class="in" placeholder="Phone">
        <input class="in" placeholder="Limitnb">
        <input class="in" placeholder="Username">
        <input class="in" placeholder="Password">
        </form>
        <button class="modal-btn" onclick="closeModal()">Save</button>
    </div>
</div>
<div id="addproduct">
    <div id="modal" class="modalBox">
        <div class="close">
        <h2 id="modalTitle3"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input class="in" id="f1" placeholder="Type">
        <input class="in" placeholder="Price">
        <input class="in" placeholder="quantity">
        <input class="in" type="file" name="img" placeholder="Select image about the product">
        </form>
        <button class="modal-btn" onclick="closeModal()">Save</button>
    </div>
</div>
<div id="addsection">
    <div id="modal" class="modalBox">
       <div class="close">
        <h2 id="modalTitle4"></h2>
        <i class="fa-solid fa-xmark" onclick="closeModal()"></i>
        </div>
        <form action="" method="post">
        <input class="in" type="text" name="type" placeholder="sec Type">
        <input class="in" type="text" name="type" placeholder="sec price">
        <input class="in" type="text" name="type" placeholder="course type">
        <input class="in" type="time" name="sessiontime" placeholder="sessiontime">
        <input class="in" type="date" name="sessiondate" placeholder="sessiondate">
        </form>
        <button class="modal-btn" onclick="closeModal()">Save</button>
    </div>
</div>
<div id="logout">
 <div id="modal" class="modalBox">
        <h2>Are you sure to logout your account</h2>
        <a href="logout.php" class="modal-href">Yes</a>
        <a href="admindashboard.php" class="modal-href">No</a>
    </div>
</div>
<?php
include 'js.php';
?>
</body>
</html>
