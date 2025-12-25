<?php
session_start();
$admin_name=$_SESSION["username"];
include '../connect.php';
include 'AdminFunctions.php';
$query2="SELECT * FROM users WHERE username='$admin_name'";
$resultadminid=mysqli_query($conn,$query2);
if($row2=mysqli_fetch_assoc($resultadminid)){
    $admin_id=$row2["Admin_id"];
}
// Get member info for editing
if (isset($_POST["edit"])) {
    $member_id = $_POST["edit"];
    // Fetch member data
    $memberQuery = "SELECT * FROM member WHERE mid = '$member_id'";
    $memberResult = mysqli_query($conn, $memberQuery);
    $member = mysqli_fetch_assoc($memberResult);

    // Fetch all coaches for the select
    $coachQuery = "SELECT * FROM coach WHERE Admin_id='$admin_id'";
    $coachResult = mysqli_query($conn, $coachQuery);

    // Fetch all sections for the select
    $sectionQuery = "SELECT * FROM section WHERE Admin_id='$admin_id'";
    $sectionResult = mysqli_query($conn, $sectionQuery);

    echo "
    <div class='modalBox'>
        <h2>Update Member</h2>
        <form action='' method='post'>
            <input type='hidden' name='member_id' value='{$member['mid']}'>
            
            <input type='text' class='in' name='memberfname' value='{$member['fname']}' placeholder='First Name'>
            <input type='text' class='in' name='memberlname' value='{$member['lname']}' placeholder='Last Name'>
            <input type='number' class='in' name='memberage' value='{$member['age']}' placeholder='Age'>

            <label style='margin-top:5px;'>Gender:</label>
        <div style='color:#fff;'>
       <input type='radio' name='membergender' value='Male' " . (($member['gender'] == 'Male') ? 'checked' : '') . "> Male
<input type='radio' name='membergender' value='Female' " . (($member['gender'] == 'Female') ? 'checked' : '') . "> Female
        </div>

            <label>Coach:</label>
            <select class='in' name='coachofmember'>
                <option value=''>--Select Coach--</option>";
                while ($coach = mysqli_fetch_assoc($coachResult)) {
                    $selected = ($coach['cid'] == $member['cid']) ? "selected" : "";
                    echo "<option value='{$coach['cid']}' $selected>{$coach['fname']}</option>";
                }
    echo "</select>

            <label>Subscription Date:</label>
            <input type='date' class='in' name='sub_date' value='{$member['sub_date']}'>
            <label>End Date:</label>
            <input type='date' class='in' name='end_date' value='{$member['end_date']}'>
            
            <label>Section:</label>
            <select class='in' name='membersection'>
                <option value=''>--Select Section--</option>";
                while ($section = mysqli_fetch_assoc($sectionResult)) {
                    $selected = ($section['section_id'] == $member['section_id']) ? "selected" : "";
                    echo "<option value='{$section['section_id']}' $selected>{$section['sectype']}</option>";
                }
    echo "</select>

            <input type='number' class='in' name='memberweight' value='{$member['weight']}' placeholder='Weight (kg)'>
            <input type='number' class='in' name='memberheight' value='{$member['height']}' placeholder='Height (cm)'>
            <input type='number' class='in' name='memberlock' value='{$member['locknb']}' placeholder='Locker #'>
            <input type='text' class='in' name='memberphone' value='{$member['phonenb']}' placeholder='Phone'>

            <button type='submit' class='modal-href' name='update'>Update</button>
        </form>
    </div>";
}
// Handle update
// Handle update
if (isset($_POST["update"])) {
    $member_id = $_POST['member_id'];
    $fname = $_POST['memberfname'];
    $lname = $_POST['memberlname'];
    $age = $_POST['memberage'];
    $gender = $_POST['membergender'];
    $coach = $_POST['coachofmember'];
    $sub_date = $_POST['sub_date'];
    $end_date = $_POST['end_date'];
    $section = $_POST['membersection'];
    $weight = $_POST['memberweight'];
    $height = $_POST['memberheight'];
    $lock = $_POST['memberlock'];
    $phone = $_POST['memberphone'];

    // Handle coach ID safely
    if (!empty($coach)) {
        $query0 = "SELECT cid FROM coach WHERE cid='$coach' AND Admin_id='$admin_id'";
        $resultcoachid = mysqli_query($conn, $query0);
        $row = mysqli_fetch_assoc($resultcoachid);
        $cid = $row['cid'] ?? 'NULL';
    } else {
        $cid = 'NULL';
    }

    // Handle section ID safely
    if (!empty($section)) {
        $query1 = "SELECT section_id FROM section WHERE section_id='$section' AND Admin_id='$admin_id'";
        $resultsectionid = mysqli_query($conn, $query1);
        $row1 = mysqli_fetch_assoc($resultsectionid);
        $secid = $row1['section_id'] ?? 'NULL';
    } else {
        $secid = 'NULL';
    }

    // Build query using integers and NULL correctly
    $query = "
        UPDATE member SET
            fname = '$fname',
            lname = '$lname',
            age = $age,
            gender = '$gender',
            cid = " . ($cid === 'NULL' ? "NULL" : $cid) . ",
            sub_date = '$sub_date',
            end_date = '$end_date',
            section_id = " . ($secid === 'NULL' ? "NULL" : $secid) . ",
            weight = $weight,
            height = $height,
            locknb = $lock,
            phonenb = '$phone'
        WHERE mid = $member_id AND Admin_id = $admin_id
    ";

    mysqli_query($conn, $query);
    header("Location:admindashboard.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Member</title>
<link rel="stylesheet" href="updatestyle.css">
</head>
<body>

</body>
</html>
