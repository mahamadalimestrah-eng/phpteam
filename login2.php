<?php
session_start();
include 'connect.php';

$error["login"] = "";

if (isset($_POST['login'])) {
    $name = trim($_POST['name'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if ($name === '' || $pass === '') {
        $error['login'] = "Please fill all fields";
    } else {
        // Prepared statement to prevent SQL injection
       $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
       $stmt->bind_param("s", $name);   // FIX HERE
       $stmt->execute();
       $result = $stmt->get_result();


        if ($result && $result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Plain text password check (if stored hashed, use password_verify)
            if ($pass === $row['password']) {
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['Admin_id'];
                $_SESSION['role'] = $row['role'];

                if ($row["role"] == 0) {
                    // Admin
                      $_SESSION['username'] = $row['username'];
                    header("Location: admin/admindashboard.php");
                    exit();
                }
                else if($row["role"] == 1 && $row["is_logged_in"] == 0){
                        header("Location: forgetpassword.php");
                        exit;
                    }
                 else {
                    // Coach
                  // Coach
              $coach_id = (int) $row['cid'];
              $_SESSION['cid'] = $coach_id;

              $stmt2 = $conn->prepare("SELECT fname, lname FROM coach WHERE cid=? LIMIT 1");
              $stmt2->bind_param("i", $coach_id);
              $stmt2->execute();
              $coachResult = $stmt2->get_result();

      if ($coachRow = $coachResult->fetch_assoc()) {
                 $_SESSION['coach_name'] = $coachRow['fname'] . ' ' . $coachRow['lname'];
    }   else {
                 $_SESSION['coach_name'] = 'Coach'; // keep cid
      }

                    header("Location: coach/home.php");
                    exit();
                }
            } else {
                $error['login'] = "Incorrect username or password";
            }
        } else {
            $error['login'] = "Incorrect username or password";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gym Login</title>
<link rel="stylesheet" href="login.css">
</head>
<body>
<form method="POST">
    <div id="hello">
        <h1 id="welcome">Hello, Welcome!</h1>
        <p id="account">Gym System</p>
    </div>
    <div id="loginDiv">
        <h1 id="title">Login</h1>
        <input type="text" placeholder="Username" name="name" required autocomplete="new-password">
        <input type="password" placeholder="Password" name="password" required autocomplete="new-password">
        <a href="forgetpassword.php?type=admin" id="forget">Forgot Password?</a>
        <button type="submit" name="login">Login</button>
        <div id="error">
         <?php
if (isset($error['login']) || isset($_SESSION['message'])) {
    echo "<p style='color:red'>" 
         . ($error['login'] ?? '') 
         . ($_SESSION['message'] ?? '') 
         . "</p>";
}
?>

        </div>
    </div>
</form>
</body>
</html>
