<?php
session_start();
include '../connect.php';
include 'AdminFunctions.php';

$admin_name = $_SESSION["username"];

// Get admin id
$queryAdmin = "SELECT * FROM users WHERE username='$admin_name'";
$resultAdmin = mysqli_query($conn, $queryAdmin);
if ($rowAdmin = mysqli_fetch_assoc($resultAdmin)) {
    $admin_id = $rowAdmin["Admin_id"];
}

// Get section info for editing
if (isset($_POST["edit"])) {
    $section_id = $_POST["edit"];

    $sectionQuery = "SELECT * FROM section WHERE Section_id='$section_id' AND Admin_id='$admin_id'";
    $sectionResult = mysqli_query($conn, $sectionQuery);
    $section = mysqli_fetch_assoc($sectionResult);

    echo "
    <div class='modalBox'>
        <h2>Update Section</h2>
        <form action='' method='post'>
            <input type='hidden' name='section_id' value='{$section['section_id']}'>
            
            <input type='text' class='in' name='sectype' value='{$section['sectype']}' placeholder='Section Type'>
            <input type='number' class='in' name='secprice' value='{$section['secprice']}' placeholder='Price'>
            <input type='text' class='in' name='seccourse' value='{$section['coursetype']}' placeholder='Course Type'>
            <input type='text' class='in' name='sessiontime' value='{$section['sessiontime']}' placeholder='Session Time'>
            <input type='text' class='in' name='sessionday' value='{$section['sessiondate']}' placeholder='Session Day'>
            
            <button type='submit' class='modal-href' name='update'>Update</button>
        </form>
    </div>";
}

// Handle update
if (isset($_POST["update"])) {
    $section_id   = $_POST['section_id'];
    $sectype      = $_POST['sectype'];
    $secprice     = $_POST['secprice'];
    $seccourse    = $_POST['seccourse'];
    $sessiontime  = $_POST['sessiontime'];
    $sessionday   = $_POST['sessionday'];

    $queryUpdate = "UPDATE section SET
                        sectype='$sectype',
                        secprice='$secprice',
                        coursetype='$seccourse',
                        sessiontime='$sessiontime',
                        sessiondate='$sessionday'
                    WHERE section_id='$section_id' AND Admin_id='$admin_id'";

    mysqli_query($conn, $queryUpdate);
    header("Location: admindashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Section</title>
<link rel="stylesheet" href="updatestyle.css">
</head>
<body>
</body>
</html>
