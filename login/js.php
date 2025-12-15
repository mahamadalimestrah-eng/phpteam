   <script>
   const addmembers = document.getElementById("addmember");
    const addcoachs = document.getElementById("addcoach");
    const addproducts = document.getElementById("addproduct");
    const addsections = document.getElementById("addsection");
    const logout = document.getElementById("logout");
    const dashboard = document.getElementById("dashboard"); 
    const main=document.getElementById("main");
    const addbutton=document.getElementById("addbutton");   
    const searchinput=document.getElementById("searchinput");
    const currentsection=document.getElementById("currentSection");
  let currentSection = "<?php echo $currentSection; ?>";
const gainChart = document.getElementById('gymGainsChart');

if (gainChart) {
    new Chart(gainChart, {
        type: 'line',
        data: {
            labels: ["Jan","Feb","Mar","Apr","May","Jun","July","August","September","October","November","December"],
            datasets: [{
                label: "Gym Gains ($)",
                data: [100,200,300,400,500,600,700,800,900,1000,1100,1200],
                borderWidth: 3,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
}

function openSection(sec) {
    currentSection = sec;

    document.getElementById("title").innerText =
        sec.charAt(0).toUpperCase() + sec.slice(1);

    if (searchinput) {
        searchinput.placeholder =
            "Search For " + sec.charAt(0).toUpperCase() + sec.slice(1) + "...";
    }

    if (currentsection) {
        currentsection.value = sec;
    }

    // Hide all section tables
    const sectionTables = ['membersSection','coachesSection','productsSection','sectionSection'];
   for(var i=0;i<sectionTables.length;i++){
        const el = document.getElementById(sectionTables[i]);
        if(el) el.style.display = 'none';
   }
    // Show current section
    if(sec === 'members') document.getElementById('membersSection').style.display = 'flex';
    else if(sec === 'coaches') document.getElementById('coachesSection').style.display = 'flex';
    else if(sec === 'products') document.getElementById('productsSection').style.display = 'flex';
    else if(sec === 'section') document.getElementById('sectionSection').style.display = 'flex';

    // Dashboard handling
    if(sec === 'dashboard'){
        addbutton.style.display = "none";
        dashboard.style.display = "flex";
    } else {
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
</script>