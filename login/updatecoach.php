<?php
session_start();
$admin_name = $_SESSION["username"];
include 'connect.php';
include 'AdminFunctions.php';

// Get admin id
$queryAdmin = "SELECT * FROM admin WHERE username='$admin_name'";
$resultAdmin = mysqli_query($conn, $queryAdmin);
if ($rowAdmin = mysqli_fetch_assoc($resultAdmin)) {
    $admin_id = $rowAdmin["Admin_id"];
}

// Get coach info for editing
if (isset($_POST["edit"])) {
    $coach_id = $_POST["edit"];

    // Fetch coach data
    $coachQuery = "SELECT * FROM coach WHERE cid='$coach_id' AND Admin_id='$admin_id'";
    $coachResult = mysqli_query($conn, $coachQuery);
    $coach = mysqli_fetch_assoc($coachResult);

    // Fetch all sections for this admin
    $sectionQuery = "SELECT * FROM section WHERE Admin_id='$admin_id'";
    $sectionResult = mysqli_query($conn, $sectionQuery);

    echo "
    <div class='modalBox'>
        <h2>Update Coach</h2>
        <form action='' method='post'>
            <input type='hidden' name='coach_id' value='{$coach['cid']}'>

            <input type='text' class='in' name='coachfname' value='{$coach['fname']}' placeholder='First Name'>
            <input type='text' class='in' name='coachlname' value='{$coach['lname']}' placeholder='Last Name'>
            <input type='number' class='in' name='coachage' value='{$coach['age']}' placeholder='Age'>

            <label style='margin-top:5px;'>Gender:</label>
            <div style='color:#fff;'>
                <input type='radio' name='coachgender' value='Male' " . (($coach['gender'] == 'Male') ? 'checked' : '') . "> Male
                <input type='radio' name='coachgender' value='Female' " . (($coach['gender'] == 'Female') ? 'checked' : '') . "> Female
            </div>
            <label>Rate:</label>
            <input type='number' class='in' name='coachrate' min='0' max='5' value='{$coach['rate']}' placeholder='Rate'>
            <label>Section:</label>
            <select class='in' name='coachsection' required>
                <option value=''>--Select Section--</option>";
                while ($section = mysqli_fetch_assoc($sectionResult)) {
                    $selected = ($section['section_id'] == $coach['section_id']) ? "selected" : "";
                    echo "<option value='{$section['section_id']}' $selected>{$section['sectype']}</option>";
                }
    echo "</select>

            <label>Salary:</label>
            <input type='number' class='in' name='coachsalary' value='{$coach['salary']}' placeholder='Salary'>

            <label>Experience:</label>
            <input type='text' class='in' name='coachexperience' value='{$coach['experience']}' placeholder='Experience'>

            <label>Training Days:</label>
            <input type='text' class='in' name='trainingdays' value='{$coach['trainingdays']}' placeholder='Training Days'>

            <label>Locker #:</label>
            <input type='number' class='in' name='coachlock' value='{$coach['locknb']}' placeholder='Locker #'>

            <label>Phone:</label>
            <input type='text' class='in' name='coachphone' value='{$coach['phonenb']}' placeholder='Phone'>

            <label>Username:</label>
            <input type='text' class='in' name='coachusername' value='{$coach['username']}' placeholder='Username'>

            <label>Password:</label>
            <input type='password' class='in' name='coachpassword' value='{$coach['password']}' placeholder='Password'>

            <button type='submit' class='modal-href' name='update'>Update</button>
        </form>
    </div>";
}
$secid='';
// Handle update
if (isset($_POST["update"])) {
    $coach_id      = $_POST['coach_id'];
    $fname         = $_POST['coachfname'];
    $lname         = $_POST['coachlname'];
    $age           = $_POST['coachage'];
    $gender        = $_POST['coachgender'];
    $rate        = $_POST['coachrate'];
    $section_id    = $_POST['coachsection'];
    $salary        = $_POST['coachsalary'];
    $experience    = $_POST['coachexperience'];
    $trainingdays  = $_POST['trainingdays'];
    $lock          = $_POST['coachlock'];
    $phone         = $_POST['coachphone'];
    $username      = $_POST['coachusername'];
    $password      = $_POST['coachpassword'];
    $queryUpdate = "UPDATE coach SET
                        fname = '$fname',
                        lname = '$lname',
                        age = '$age',
                        gender = '$gender',
                        rate='$rate',
                        section_id = '$section_id',
                        salary = '$salary',
                        experience = '$experience',
                        trainingdays = '$trainingdays',
                        locknb = '$lock',
                        phonenb = '$phone',
                        username = '$username',
                        password = '$password'
                    WHERE cid = '$coach_id' AND Admin_id = '$admin_id'";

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
<title>Update Coach</title>
<link rel="stylesheet" href="updatestyle.css">
</head>
<body>
</body>
</html>
