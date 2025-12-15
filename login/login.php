<?php
session_start();
include 'connect.php';
$error = [];
if(isset($_POST['login'])){
  if(isset($_POST['adminpanel']) && isset($_POST["adminpassword"])){
    $name = $_POST['adminpanel'];
$pass = $_POST['adminpassword'];
$sql = "SELECT * FROM admin WHERE username='$name' AND password='$pass'";
$redirect="testadmindashboard.php";

  }
 else if(isset($_POST['coachpanel']) && isset($_POST["coachpassword"])){
    $name = $_POST['coachpanel'];
    $pass = $_POST['coachpassword'];
   $sql = "SELECT * FROM coach WHERE username='$name' AND password='$pass'"; 
   $redirect="dashboardcoach.php";
  }else {
        $error["login"] = "Missing form fields";
    }
    if(isset($sql)){
$result = mysqli_query($conn,$sql);
if(mysqli_num_rows($result) === 1){
    $row = mysqli_fetch_assoc($result);
    if( $row['username'] === $name && $row['password'] === $pass ){ 
        $_SESSION['login']=true;
        $_SESSION['username'] = $row['username'];
        header("Location:$redirect");
        exit();
    }else{
        $error["login"] = "Invalid username or password";
    }
}else{
        $error["login"] = "Invalid username or password";
    }
}
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <form  method="POST">   
        <div id="hello">
            <h1 id="welcome">Hello, Welcome!</h1>
            <p id="account"> Gym System</p>
            <button id="ascoach"  name="ch" type="button">Login As a Coach</button>
            
        </div>
        <div id="loginDiv">
            <h1 id="title">Login As Admin</h1>
            <input type="text" placeholder="Username" id="user" name="adminpanel" autocomplete="new-password" required>
            <input type="password" placeholder="Password" id="pass" name="adminpassword" autocomplete="new-password" required>
            <a href="forgetpassword.php?type=admin" id="forget">Forgot Password?</a>
            <button name="login" type="submit">Login</button>
            <div id="error">
                <?php
                if(isset($error['login'])){
                    echo "<p style='color:red' id='error'>".$error['login']."</p>";
                }
                ?>
        </div>
    </form>
    <script src="login.js"></script>
</body>
</html>