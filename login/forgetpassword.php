     <?php
session_start();
$message="";
function NewPassword($type){
    include 'connect.php';
    $message="";
    if(isset($_POST["username"]) && isset($_POST["newpassword"])){
        $username=$_POST['username'];
        $newpassword=$_POST["newpassword"];
        $query1="SELECT * FROM $type WHERE username='$username'";
        $sql=mysqli_query($conn,$query1);
       if(mysqli_fetch_assoc($sql)){
             $query="UPDATE $type
            SET password='$newpassword'
            WHERE username='$username'
            ";
            mysqli_query($conn,$query);
           return "<p style='color:green;'>The password is updated</p>";
            }else{
               return "<p style='color:red;'>Invalid username</p>";
            }
        }else{
return "<p style='color:red;'>Field required</p>";
}
}


if(isset($_GET["type"])){
    $type=$_GET["type"];
if(isset($_POST["save"])){
   $message=NewPassword($type);
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        display: flex;
        flex-direction:column;
        align-items:center;
        justify-content:center;
        background-color: black;
        height:300px;
        width: 400px;
        color:white;
        font-size:large;
        border-radius:10px;
        box-shadow:10px 10px 10px 10px rgba(0,0,0,0.5);
    }
     form input{
        border-radius:5px;
        padding:5px;
        background-color:gold;
    }
     form button{
        color: black;
        width: 175px;
        padding:10px; 
        border-radius:8px; 
        background:#f7c843; 
        border:0; 
        cursor:pointer;
        font-weight:bold;
        margin-top:10px;
        text-align: center;
    }
</style>
</head>
<body>

    <form action="" method="post">
         <label for="new">Username:</label>
         <input type="text" name="username" id="user">
         <label for="new">NewPassword:</label>
         <input type="password" name="newpassword" id="new">
         <button type="submit" name="save">Save</button>
         <?php echo $message;?>
    </form>

</body>
</html>