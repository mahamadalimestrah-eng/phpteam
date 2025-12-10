<?php
session_start();
include 'connect.php';
$error = [];
if(isset($_POST['login'])){
  if(isset($_POST['adminpanel']) && isset($_POST["adminpassword"])){
    $name = $_POST['adminpanel'];
$pass = $_POST['adminpassword'];
$sql = "SELECT * FROM admin WHERE username='$name' AND password='$pass'";
$redirect="admindashboard.php";

  }
  if(isset($_POST['coachpanel']) && isset($_POST["coachpassword"])){
    $name = $_POST['coachpanel'];
    $pass = $_POST['coachpassword'];
   $sql = "SELECT * FROM coach WHERE username='$name' AND password='$pass'"; 
   $redirect="dashboardcoach.php";
  }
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
}








}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Document</title>
    <link rel="stylesheet" href="home.css">
   <style>
        body{
            margin: 0;
            padding: 0;
            height: 100vh;
            background-image: url(gymimage/gym.jpg);
            background-size: cover;
            background-attachment: fixed;
            background-position: top;
            background-repeat: no-repeat;
            background-color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            
        }
        form{
            width: 60%;
            height: 450px;
            background-color: white;
            border-radius: 20px;
            display: flex;
        }
        #hello{
            width: 50%;
            background-color:black;
            background-repeat: no-repeat;
            background-size: cover;
            border-radius: 20px 85px 85px 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
   
    @keyframes move {
  0% { transform: translateX(0); border-radius: 20px 85px 85px 20px; }
  100% {transform: translateX(100%); border-radius: 85px 20px 20px 85px; }
}
    @keyframes move1 {
  0% { transform: translateX(100%);border-radius: 85px 20px 20px 85px; }
  100% {transform: translateX(0%); border-radius: 20px 85px 85px 20px; }
}
    @keyframes moveback {
  0% { transform: translateX(0); }
  50%{ opacity: 0; }
  100% { transform: translateX(-100%); }
}
    @keyframes moveforward {
  0% { transform: translateX(-100%); }
   50%{ opacity: 0; }
  100% { transform: translateX(0); }
}

        #hello h1{
            color:white;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            margin-bottom: 0;
        }
        #hello p{
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: x-large;
            font-weight:550;
            margin-top: 10px;
        }
        #hello button{
            background-color: gold;
            padding: 10px 50px;
            border: 1.5px solid white;
            color: white;
            font-weight: 600;
            border-radius: 5px;
            transition: 0.5s;
            font-size: large;
        }
        #hello button:hover{
            background-color: black;
            cursor: pointer;
        }
        #loginDiv{
            width: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 15px;
        }
        #loginDiv h1{
            font-family: 'Poppins', sans-serif;
            margin-bottom: 0;
        }
        #loginDiv input{
            width: 90%;
            padding: 12px;
            background-color:gold;
            border: none;
            border-radius: 5px;
            color:black;
        }
        #loginDiv a{
            font-family: 'Poppins', sans-serif;
            font-size: 15px;
            text-decoration: none;
        }
         #loginDiv a:hover{
            text-decoration: underline;
            color: gold;
        }
        #loginDiv button{
            width: 90%;
            background-color:gold;
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: large;
            font-weight: 500;
            border: none;
            border-radius: 5px;
            padding: 12px;
            margin-bottom: 0;
            transition: 0.5s;
        }
        #loginDiv button:hover{
            background-color: black;
            cursor: pointer;
        }
    </style>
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
            <a href="">Forgot Password?</a>
            <button name="login" type="submit">Login</button>
            <div id="error">
                <?php
                if(isset($error['login'])){
                    echo "<p style='color:red'>".$error['login']."</p>";
                }
                ?>
        </div>
    </form>
    <script>
    const hello = document.getElementById("hello");
    const ascoach = document.getElementById("ascoach");
    const loginDiv = document.getElementById("loginDiv");
    const newdiv = document.getElementById("newdiv");
    const title = document.getElementById("title");
    const inputuser = document.getElementById("user");
    const pass = document.getElementById("pass");
   
    let isCoach = false;

    ascoach.addEventListener("click", toggleLogin);

    function toggleLogin() { 
    isCoach = !isCoach;

    if (isCoach) {
        loginDiv.style.position="sticky";
        hello.style.animation="move 2s forwards";
        loginDiv.style.animation="moveback 2s forwards";
        title.innerText = "Login As Coach";
        inputuser.placeholder="Username";
        ascoach.innerText = "Login As Admin";
       inputuser.name="coachpanel";
        pass.name="coachpassword";
    } else {
        ascoach.innerText = "Login As Coach";
        title.innerHTML="Login As Admin";
        loginDiv.style.position = "sticky";
        hello.style.position="sticky";
        hello.style.animation="move1 2s forwards";
        loginDiv.style.animation="moveforward 2s forwards";
        hello.style.transition="2s";
        inputuser.name="adminpanel";
       pass.name="adminpassword";
    }
}

    </script>
</body>
</html>