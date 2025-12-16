<?php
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
        echo "<script>alert('Locker # $memberlock is already taken. Please choose another locker.');</script>"; 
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
        echo "<script>alert('Locker # $coachlock is already taken. Please choose another locker.');</script>"; 
    }
    else if(mysqli_num_rows($checkusernameresult)>0){
         echo "<script>alert('Username $coachUsername is already taken. Please choose another username.');</script>"; 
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
?>