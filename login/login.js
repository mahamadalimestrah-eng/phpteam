  const hello = document.getElementById("hello");
    const ascoach = document.getElementById("ascoach");
    const loginDiv = document.getElementById("loginDiv");
    const newdiv = document.getElementById("newdiv");
    const title = document.getElementById("title");
    const inputuser = document.getElementById("user");
    const pass = document.getElementById("pass");
    const error=document.getElementById("error");
    const forget=document.getElementById("forget");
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
        error.innerHTML="";
        forget.href="forgetpassword.php?type=coach";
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
        error.innerHTML="";
        forget.href="forgetpassword.php?type=admin";
    }
}