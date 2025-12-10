<script>  
const myswitch = document.getElementById("mySwitch");
    const addmembers = document.getElementById("addmember");
    const addcoachs = document.getElementById("addcoach");
    const addproducts = document.getElementById("addproduct");
    const addsections = document.getElementById("addsection");
    const logout = document.getElementById("logout");
    const dashboard = document.getElementById("dashboard"); 
    const main=document.getElementById("main");
    const addbutton=document.getElementById("addbutton");   
    const searchinput=document.getElementById("searchinput");
    let currentSection = "dashboard";
    const gainChart = document.getElementById('gymGainsChart');
new Chart(gainChart, {
    type: 'line', // or 'bar'
    data: {
        labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],  // months
        datasets: [{
            label: "Gym Gains ($)",
            data: [<?php echo $gain;?>, <?php echo $gain-10;?>,<?php echo $gain-20;?>, <?php echo $gain-30;?>, <?php echo $gain-40;?>, <?php echo $gain-50;?>],  // profits per month
            borderWidth: 3,
            tension: 0.3,
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
function openSection(sec){
    currentSection = sec;
    document.getElementById("title").innerText = sec.charAt(0).toUpperCase() + sec.slice(1);
    searchinput.placeholder="Search For "+sec.charAt(0).toUpperCase()+ sec.slice(1)+"...";
    if(currentSection=="dashboard"){
       addbutton.style.display = "none";
       dashboard.style.display="flex";
       searchinput.placeholder="Search In Dashboard...";
    }else{
      addbutton.style.display = "flex";
      dashboard.style.display = "none";
    }
}
function openModal(){
     if(currentSection=="members"){
        main.style.flex = "1";
        addmembers.style.display="flex";
        document.getElementById("modalTitle1").innerText = `Add to `+currentSection;
        searchinput.placeholder="Search For Member...";
     }
     else if(currentSection=="coaches"){
          main.style.flex = "1";
        addcoachs.style.display="flex";
        document.getElementById("modalTitle2").innerText = `Add to `+currentSection;
     }
     else if(currentSection=="products"){
          main.style.flex = "1";
        addproducts.style.display="flex";
        document.getElementById("modalTitle3").innerText = `Add to `+currentSection;
     }
     else if(currentSection=="section"){
          main.style.flex = "1";
        addsections.style.display="flex";
        document.getElementById("modalTitle4").innerText = `Add to `+currentSection;
     }
     else if(currentSection=="logout"){
        logout.style.display="flex";
        main.style.display = "none";
     }
    }
function closeModal(){
    document.getElementById("addmember").style.display = "none";
    document.getElementById("addcoach").style.display = "none";
    document.getElementById("addproduct").style.display = "none";
    document.getElementById("addsection").style.display = "none";
    document.getElementById("logout").style.display = "none";
}
myswitch.addEventListener("change",toggle);
function toggle(){
    const sidebar = document.getElementById("sidebar");
    const main = document.getElementById("main");
    const titledashboard=document.getElementById("titledashboard");
    if(myswitch.checked){
        document.body.style.background = "gold";
        sidebar.style.background = "#f7c843";  
        main.style.background = "gold";        
        document.body.style.color = "white";
        titledashboard.style.backgroundColor="#f7c843";
        titledashboard.style.color="black";  
    } else {
        document.body.style.background = "#111";
        sidebar.style.background = "#000";     
        main.style.background = "#111";        
        document.body.style.color = "white";
          titledashboard.style.backgroundColor="black";
        titledashboard.style.color="gold";
    }
    
}
  
</script>