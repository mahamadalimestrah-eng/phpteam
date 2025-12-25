     <?php
session_start();
$message="";
function NewPassword(){
    include 'connect.php';
    $message="";
    if(isset($_POST["username"]) && isset($_POST["newpassword"])){
        $username=$_POST['username'];
        $newpassword=$_POST["newpassword"];
        $query1="SELECT * FROM users WHERE username='$username'";
        $sql=mysqli_query($conn,$query1);
       if(mysqli_fetch_assoc($sql)){
             $query="UPDATE users
                     SET password='$newpassword', is_logged_in=1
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
if(isset($_POST["save"])){
    $message=NewPassword();
    $_SESSION["message"]=$message;
    header("Location:login2.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
<style>
    *{
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        margin: 0;
        padding: 0;
        min-height: 100vh;
        background: linear-gradient(
            rgba(0,0,0,0.7),
            rgba(0,0,0,0.7)
        ),
        url(gymimage/gym.jpg);
        background-size: cover;
        background-position: center;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .container{
        background: rgba(0, 0, 0, 0.75);
        backdrop-filter: blur(8px);
        padding: 30px 35px;
        width: 420px;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.8);
        color: #fff;
        text-align: center;
    }

    .container h1{
        font-size: 22px;
        margin-bottom: 25px;
        color: #f7c843;
    }

    form{
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    label{
        text-align: left;
        font-size: 14px;
        color: #ddd;
    }

    input{
        padding: 10px;
        border-radius: 8px;
        border: none;
        outline: none;
        font-size: 15px;
        background: #f1f1f1;
    }

    input:focus{
        box-shadow: 0 0 0 2px #f7c843;
    }

    button{
        margin-top: 15px;
        padding: 12px;
        border-radius: 10px;
        background: linear-gradient(135deg, #f7c843, #ffb703);
        border: none;
        cursor: pointer;
        font-weight: bold;
        font-size: 16px;
        transition: 0.3s;
    }

    button:hover{
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(247,200,67,0.6);
    }

    .message{
        margin-top: 10px;
        font-size: 14px;
    }
</style>
</head>

<body>

<div class="container">
    <h1>For the best security, please change your password</h1>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>New Password</label>
        <input type="password" name="newpassword" required>

        <button type="submit" name="save">Save</button>

        <div class="message">
            <?php echo $message; ?>
        </div>
    </form>
</div>

</body>
</html>
