<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Lobster+Two:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Work+Sans:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Document</title>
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
<?php
    if(isset($_POST["coachuser"])){
        if(!empty($_POST["coachuser"])){
        $input=$_POST["coachuser"];
        echo "you are in the login as coach ".$input;
        }
    }
   if(isset($_POST["adminuser"])){
        if(!empty($_POST["adminuser"])){
        $input=$_POST["adminuser"];
        echo "you are in the login as admin ".$input;
        }
    }

?>
<form action="" method="post"> 
        <div id="hello">
            <h1 id="welcome">Hello, Welcome!</h1>
            <p id="account">To Gym System</p>
            <button type="button" id="ascoach" name="loginbutton">Login As Coach</button>
        </div>
        <div id="loginDiv">
            <h1 id="title">Login As Admin</h1>
            <input type="text" placeholder="Email" id="user" name="adminuser">
            <input type="password" placeholder="Password" id="pass">
            <a href="">Forgot Password?</a>
           <button type="submit">Login</button>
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
        inputuser.name = "coachuser";
        pass.name = "coachpassword";
        inputuser.type="text";
    } else {
        ascoach.innerText = "Login As Coach";
        title.innerHTML="Login As Admin";
        loginDiv.style.position = "sticky";
        hello.style.position="sticky";
        hello.style.animation="move1 2s forwards";
        loginDiv.style.animation="moveforward 2s forwards";
        hello.style.transition="2s";
        inputuser.placeholder="Email";
        inputuser.name = "adminuser";
        pass.name = "adminpassword";
        inputuser.type="Email";
    }
}

    </script>
</body>
</html>