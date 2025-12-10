<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Gym Admin Dashboard</title>

    <style>
        * {margin:0; padding:0; box-sizing:border-box; font-family:Inter,Arial;}
        body {background:#111; color:#fff; display:flex; height:100vh; overflow:hidden;}

        /* SIDEBAR */
        #sidebar {width:250px; background:#000; border-right:1px solid #333; padding:20px; display:flex; flex-direction:column; gap:20px;}
        #sidebar h2 {font-size:22px; color:#f7c843; text-align:center; margin-bottom:15px;}
        .nav-btn {padding:12px; border-radius:8px; background:#222; color:#fff; border:1px solid #333; text-align:left; cursor:pointer; transition:.2s;}
        .nav-btn:hover {background:#f7c843; color:#000;}

        /* MAIN */
        #main {flex:1; padding:30px; overflow-y:auto;}
        #main h1 {margin-bottom:20px;}

        /* TOP BAR */
        #topBar {display:flex; justify-content:space-between; margin-bottom:20px;}
        .search {padding:10px; width:250px; border-radius:8px; border:1px solid #444; background:#1a1a1a; color:#fff;}
        .theme-btn {padding:10px 18px; border-radius:8px; border:1px solid #444; background:#222; color:#fff; cursor:pointer;}

        /* TABLE */
        table {width:100%; border-collapse:collapse; margin-top:15px;}
        th, td {padding:12px; border-bottom:1px solid #333;}
        th {background:#222;}

        .action-btn {padding:6px 12px; border-radius:6px; border:none; cursor:pointer;}
        .edit {background:#f7c843; color:#000;}
        .delete {background:#e03f3f; color:#fff; margin-left:5px;}

        /* MODAL */
        #modal {position:fixed; inset:0; background:rgba(0,0,0,0.7); display:none; justify-content:center; align-items:center;}
        #modalBox {background:#111; padding:20px; border-radius:10px; width:320px;}
        #modalBox h2 {margin-bottom:15px; color:#f7c843;}
        .in {width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #444; background:#1a1a1a; color:#fff;}
        .modal-btn {width:100%; padding:10px; border-radius:8px; background:#f7c843; color:#000; border:0; cursor:pointer;}
    </style>
</head>
<body>

<!-- SIDEBAR -->
<div id="sidebar">
    <h2>GYM ADMIN</h2>
    <button class="nav-btn" onclick="openSection('members')">Members</button>
    <button class="nav-btn" onclick="openSection('coaches')">Coaches</button>
    <button class="nav-btn" onclick="openSection('products')">Products</button>
    <button class="nav-btn" onclick="openSection('dashboard')">Dashboard</button>
</div>

<!-- MAIN CONTENT -->
<div id="main">
    <div id="topBar">
        <input class="search" placeholder="Search..." onkeyup="searchTable(this.value)" />
        <button class="theme-btn" onclick="toggleTheme()">Toggle Theme</button>
    </div>

    <h1 id="title">Members</h1>
    <button class="modal-btn" style="width:180px;margin-bottom:15px" onclick="openModal('members')">+ Add New</button>

    <table id="dataTable"></table>
</div>

<!-- MODAL -->
<div id="modal">
    <div id="modalBox">
        <h2 id="modalTitle"></h2>
        <input class="in" id="f1" placeholder="Field 1" />
        <input class="in" id="f2" placeholder="Field 2" />
        <button class="modal-btn" onclick="saveItem()">Save</button>
    </div>
</div>

<script>
    let currentSection = "members";
    let editIndex = null;

    let db = {
        members: [ {name:"Ali", phone:"70000000"} ],
        coaches: [ {name:"Mark", phone:"71000000"} ],
        products: [ {name:"Protein", price:"20$"} ]
    };

    /* CHANGE SECTION */
    function openSection(sec){
        currentSection = sec;
        document.getElementById("title").innerText = sec.charAt(0).toUpperCase() + sec.slice(1);
        fillTable();
    }

    /* FILL TABLE */
    function fillTable(){
        let table = document.getElementById("dataTable");
        let rows = db[currentSection];

        let headers = Object.keys(rows[0] || {field1:"",field2:""});

        let html = `<tr>${headers.map(h => `<th>${h}</th>`).join("")}<th>Actions</th></tr>`;

        rows.forEach((row, i) => {
            html += `<tr>${headers.map(h => `<td>${row[h]}</td>`).join("")}
                <td>
                    <button class='action-btn edit' onclick='editItem(${i})'>Edit</button>
                    <button class='action-btn delete' onclick='deleteItem(${i})'>Delete</button>
                </td>
            </tr>`;
        });

        table.innerHTML = html;
    }

    /* OPEN MODAL FOR ADD */
    function openModal(sec){
        editIndex = null;
        document.getElementById("modalTitle").innerText = `Add to ${sec}`;
        f1.value = "";
        f2.value = "";
        modal.style.display = "flex";
    }

    /* EDIT ITEM */
    function editItem(i){
        editIndex = i;
        let item = db[currentSection][i];
        let keys = Object.keys(item);

        document.getElementById("modalTitle").innerText = `Edit ${currentSection}`;
        f1.value = item[keys[0]];
        f2.value = item[keys[1]];

        modal.style.display = "flex";
    }

    /* SAVE ITEM */
    function saveItem(){
        let v1 = f1.value;
        let v2 = f2.value;

        let keys = Object.keys(db[currentSection][0] || {field1:"",field2:""});

        if(editIndex === null){
            db[currentSection].push({[keys[0]]: v1, [keys[1]]: v2});
        } else {
            db[currentSection][editIndex] = {[keys[0]]: v1, [keys[1]]: v2};
        }

        closeModal();
        fillTable();
    }

    /* DELETE */
    function deleteItem(i){
        db[currentSection].splice(i,1);
        fillTable();
    }

    /* CLOSE MODAL */
    function closeModal(){ modal.style.display = "none"; }
    modal.onclick = e => { if(e.target === modal) closeModal(); };

    /* SEARCH */
    function searchTable(value){
        let rows = document.querySelectorAll("#dataTable tr");
        rows.forEach((r,i)=>{
            if(i === 0) return;
            r.style.display = r.innerText.toLowerCase().includes(value.toLowerCase()) ? "" : "none";
        });
    }

    /* THEME */
    function toggleTheme(){
        document.body.style.background = document.body.style.background === "#111" ? "#fff" : "#111";
        document.body.style.color = document.body.style.color === "#fff" ? "#000" : "#fff";
    }

    fillTable();
</script>

</body>
</html>
