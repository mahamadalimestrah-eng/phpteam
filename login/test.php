<!--
Gym Admin Dashboard (single-file HTML prototype)
- Purpose: front-end for gym owner to manage members, memberships, coaches, products, and sections.
- NOTE: This is a front-end-only prototype using localStorage to simulate a backend. Replace the localStorage functions with fetch() calls to your PHP endpoints (examples shown in comments).

How to use:
1. Save this file as index.html inside your project (e.g., in PhpStorm).
2. Open with a browser or run from a local server (XAMPP's htdocs) to allow fetch() to PHP endpoints.
3. To connect to PHP: implement API endpoints (see chat notes) and replace calls in api.* functions.

Database schema & API expectations are included below the script tags.

-->

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gym Admin Dashboard</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root{
      --bg:#0f1724; --card:#0b1220; --muted:#94a3b8; --accent:#06b6d4; --accent-2:#7c3aed; --glass: rgba(255,255,255,0.03);
      --radius:12px; --pad:18px; font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;
    }
    *{box-sizing:border-box}
    body{margin:0;background:linear-gradient(180deg,#061126 0%, #081427 100%);color:#e6eef8;min-height:100vh}
    .app{display:grid;grid-template-columns:260px 1fr;gap:22px;padding:28px}
    .sidebar{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:var(--radius);padding:22px;height:calc(100vh - 56px);position:sticky;top:28px}
    .logo{font-weight:700;font-size:20px;display:flex;gap:12px;align-items:center}
    .nav{margin-top:24px;display:flex;flex-direction:column;gap:8px}
    .nav button{background:transparent;border:0;color:var(--muted);text-align:left;padding:10px;border-radius:10px;cursor:pointer}
    .nav button.active{color:#fff;background:linear-gradient(90deg,var(--accent),var(--accent-2));box-shadow:0 6px 18px rgba(12,74,110,0.25)}

    .main{padding:22px}
    .header{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}
    .card{background:var(--card);padding:18px;border-radius:14px;box-shadow:0 6px 20px rgba(2,6,23,0.6)}
    .grid{display:grid;gap:14px}
    .grid.cols-3{grid-template-columns:repeat(3,1fr)}
    .small{font-size:13px;color:var(--muted)}

    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;text-align:left;font-size:14px;border-bottom:1px solid rgba(255,255,255,0.04)}
    th{color:var(--muted);font-weight:600}
    .btn{display:inline-block;padding:8px 12px;border-radius:10px;border:0;cursor:pointer}
    .btn.primary{background:var(--accent);color:#04202a}
    .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}

    .form-row{display:flex;gap:12px}
    .form-row .field{flex:1}
    input,select,textarea{width:100%;padding:10px;border-radius:10px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}

    .controls{display:flex;gap:8px;align-items:center}
    .search{padding:8px 12px;border-radius:999px;border:0;background:rgba(255,255,255,0.03);color:var(--muted)}

    /* responsive */
    @media (max-width:900px){.app{grid-template-columns:1fr}.sidebar{position:relative;height:auto}}
  </style>
</head>
<body>
  <div class="app">
    <aside class="sidebar card">
      <div class="logo">🏋‍♂ <div>GymAdmin</div></div>
      <div class="small" style="margin-top:6px">Manage members, memberships, coaches & products</div>
      <nav class="nav" id="nav">
        <button data-section="dashboard" class="active">Dashboard</button>
        <button data-section="members">Members</button>
        <button data-section="memberships">Memberships</button>
        <button data-section="coaches">Coaches</button>
        <button data-section="products">Products & Sales</button>
        <button data-section="sections">Gym Sections</button>
        <button data-section="reports">Reports</button>
      </nav>
      <div style="margin-top:auto" class="small">Logged as: <strong>Owner</strong></div>
    </aside>

    <main class="main">
      <div class="header">
        <div>
          <h2 id="pageTitle">Dashboard</h2>
          <div class="small">Overview & quick actions</div>
        </div>
        <div class="controls">
          <input id="searchInput" class="search" placeholder="Search members, products..." />
          <button id="addBtn" class="btn primary">+ Add</button>
        </div>
      </div>

      <section id="content">
        <!-- dynamic content injected here -->
      </section>
    </main>
  </div>

  <template id="dashboardTpl">
    <div class="grid cols-3" style="margin-bottom:14px">
      <div class="card">
        <div class="small">Members</div>
        <h3 id="statMembers">0</h3>
      </div>
      <div class="card">
        <div class="small">Active Memberships</div>
        <h3 id="statMemberships">0</h3>
      </div>
      <div class="card">
        <div class="small">Products in stock</div>
        <h3 id="statProducts">0</h3>
      </div>
    </div>
    <div class="card">
      <h4>Recent Registrations</h4>
      <div id="recentList" style="margin-top:12px"></div>
    </div>
  </template>

  <template id="membersTpl">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <strong>Members</strong>
        <div class="small">Total: <span id="membersCount">0</span></div>
      </div>
      <table>
        <thead><tr><th>Name</th><th>Phone</th><th>Membership</th><th>Coach</th><th>Actions</th></tr></thead>
        <tbody id="membersTable"></tbody>
      </table>
    </div>
  </template>

  <template id="membershipsTpl">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <strong>Membership Plans</strong>
        <button class="btn ghost" id="newMembership">New Plan</button>
      </div>
      <table>
        <thead><tr><th>Title</th><th>Duration (days)</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody id="membershipsTable"></tbody>
      </table>
    </div>
  </template>

  <template id="coachesTpl">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <strong>Coaches</strong>
        <button class="btn ghost" id="newCoach">New Coach</button>
      </div>
      <table>
        <thead><tr><th>Name</th><th>Specialty</th><th>Contact</th><th>Actions</th></tr></thead>
        <tbody id="coachesTable"></tbody>
      </table>
    </div>
  </template>

  <template id="productsTpl">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <strong>Products & Sales</strong>
        <button class="btn ghost" id="newProduct">Add Product</button>
      </div>
      <table>
        <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
        <tbody id="productsTable"></tbody>
      </table>
    </div>
  </template>

  <template id="sectionsTpl">
    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px">
        <strong>Gym Sections</strong>
        <button class="btn ghost" id="newSection">New Section</button>
      </div>
      <table>
        <thead><tr><th>Section</th><th>Description</th><th>Actions</th></tr></thead>
        <tbody id="sectionsTable"></tbody>
      </table>
    </div>
  </template>

  <div id="modalRoot"></div>

  <script>
    // Simple front-end app that stores data in localStorage. Replace storage functions with fetch() to your PHP APIs.
    const state = {
      members: [], memberships: [], coaches: [], products: [], sections: []
    };

    // ---------- Storage API (localStorage) ----------
    const STORAGE_KEY = 'gym_admin_v1';
    function loadState(){
      const raw = localStorage.getItem(STORAGE_KEY);
      if(raw){
        try{Object.assign(state, JSON.parse(raw));}catch(e){console.error(e)}
      } else {
        // seed sample data
        state.memberships = [ {id:1,title:'Monthly',duration:30,price:50},{id:2,title:'Quarter',duration:90,price:130} ];
        state.coaches = [{id:1,name:'Ahmed',specialty:'Bodybuilding',phone:'+96170123456'}];
        state.sections = [{id:1,name:'Bodybuilding',desc:'Weights area'},{id:2,name:'Boxing',desc:'Ring & bags'}];
        state.products = [{id:1,name:'Protein Powder',price:40,stock:15}];
        state.members = [{id:1,name:'M Ali',phone:'+96170000000',membershipId:1,coachId:1,joined:'2025-11-20'}];
        saveState();
      }
    }
    function saveState(){ localStorage.setItem(STORAGE_KEY, JSON.stringify(state)); }

    // ---------- API placeholder functions (replace with fetch POST/GET to PHP) ----------
    const api = {
      getMembers: async ()=> { return state.members; },
      addMember: async (m)=> { m.id = Date.now(); state.members.unshift(m); saveState(); return m; },
      updateMember: async (id, data)=> { const i=state.members.findIndex(x=>x.id===id); if(i>-1){state.members[i]=Object.assign(state.members[i],data);saveState();return state.members[i];} },
      deleteMember: async (id)=>{ state.members = state.members.filter(x=>x.id!==id); saveState(); },
      // Similar for memberships, coaches, products, sections
      getMemberships: async ()=> state.memberships,
      addMembership: async (m)=>{ m.id=Date.now(); state.memberships.push(m); saveState(); return m; },
      getCoaches: async ()=> state.coaches,
      addCoach: async (c)=>{ c.id=Date.now(); state.coaches.push(c); saveState(); return c; },
      getProducts: async ()=> state.products,
      addProduct: async (p)=>{ p.id=Date.now(); state.products.push(p); saveState(); return p; },
      getSections: async ()=> state.sections,
      addSection: async (s)=>{ s.id=Date.now(); state.sections.push(s); saveState(); return s; }
    };

    // Example of how you'd replace with PHP fetch:
    /*
    async function fetchMembersFromServer(){
      const res = await fetch('/api/members.php');
      return await res.json();
    }
    async function postMemberToServer(member){
      await fetch('/api/members.php', {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(member)});
    }
    */

    // ---------- UI Rendering ----------
    const content = document.getElementById('content');
    const tpl = id=>document.getElementById(id).content.cloneNode(true);
    const navButtons = document.querySelectorAll('#nav button');
    navButtons.forEach(b=>b.addEventListener('click', ()=>{ navButtons.forEach(x=>x.classList.remove('active')); b.classList.add('active'); showSection(b.dataset.section); }));

    document.getElementById('addBtn').addEventListener('click', ()=>{ const active = document.querySelector('#nav button.active').dataset.section; openQuickAdd(active); });
    document.getElementById('searchInput').addEventListener('input', (e)=>{ renderActiveList(); });

    function showSection(name){ document.getElementById('pageTitle').innerText = name.charAt(0).toUpperCase()+name.slice(1); renderSection(name); }

    async function renderSection(name){ content.innerHTML=''; if(name==='dashboard'){ const node = tpl('dashboardTpl'); content.appendChild(node); renderDashboard(); }
      if(name==='members'){ content.appendChild(tpl('membersTpl')); renderMembers(); }
      if(name==='memberships'){ content.appendChild(tpl('membershipsTpl')); renderMemberships(); }
      if(name==='coaches'){ content.appendChild(tpl('coachesTpl')); renderCoaches(); }
      if(name==='products'){ content.appendChild(tpl('productsTpl')); renderProducts(); }
      if(name==='sections'){ content.appendChild(tpl('sectionsTpl')); renderSections(); }
      if(name==='reports'){ content.appendChild(renderReports()); }
    }

    async function renderDashboard(){
      const members = await api.getMembers();
      const memberships = await api.getMemberships();
      const products = await api.getProducts();
      document.getElementById('statMembers').innerText = members.length;
      document.getElementById('statMemberships').innerText = memberships.length;
      document.getElementById('statProducts').innerText = products.reduce((s,p)=>s+p.stock,0);
      const list = document.getElementById('recentList'); list.innerHTML='';
      members.slice(0,6).forEach(m=>{ const d = document.createElement('div'); d.className='small'; d.innerText = ${m.name} • ${m.phone} • joined ${m.joined || 'N/A'}; list.appendChild(d); });
    }

    async function renderMembers(){
      const members = await api.getMembers();
      const memberships = await api.getMemberships();
      const coaches = await api.getCoaches();
      document.getElementById('membersCount').innerText = members.length;
      const tbody = document.getElementById('membersTable'); tbody.innerHTML='';
      const q = document.getElementById('searchInput').value.toLowerCase();
      members.filter(m=> (m.name + ' ' + (m.phone||'')).toLowerCase().includes(q) ).forEach(m=>{
        const tr = document.createElement('tr');
        const membership = memberships.find(x=>x.id===m.membershipId);
        const coach = coaches.find(x=>x.id===m.coachId);
        tr.innerHTML = <td>${m.name}</td><td>${m.phone||''}</td><td>${membership?membership.title:'-'}</td><td>${coach?coach.name:'-'}</td><td><button class='btn ghost' data-id='${m.id}' data-action='edit'>Edit</button> <button class='btn' data-id='${m.id}' data-action='del'>Delete</button></td>;
        tbody.appendChild(tr);
      });
      tbody.querySelectorAll('button').forEach(b=>b.addEventListener('click', async (e)=>{
        const id = Number(b.dataset.id); if(b.dataset.action==='edit') openMemberForm(id); else { if(confirm('Delete member?')){ await api.deleteMember(id); renderMembers(); } }
      }));
    }

    async function renderMemberships(){ const list = await api.getMemberships(); const tbody = document.getElementById('membershipsTable'); tbody.innerHTML=''; list.forEach(p=>{ const tr=document.createElement('tr'); tr.innerHTML=<td>${p.title}</td><td>${p.duration}</td><td>${p.price}</td><td><button class='btn ghost' data-id='${p.id}' data-action='edit'>Edit</button></td>; tbody.appendChild(tr); }); document.getElementById('newMembership').addEventListener('click', ()=>openMembershipForm()); }
    async function renderCoaches(){ const list=await api.getCoaches(); const tbody=document.getElementById('coachesTable'); tbody.innerHTML=''; list.forEach(c=>{ const tr=document.createElement('tr'); tr.innerHTML=<td>${c.name}</td><td>${c.specialty}</td><td>${c.phone||''}</td><td><button class='btn ghost' data-id='${c.id}' data-action='edit'>Edit</button></td>; tbody.appendChild(tr); }); document.getElementById('newCoach').addEventListener('click', ()=>openCoachForm()); }
    async function renderProducts(){ const list=await api.getProducts(); const tbody=document.getElementById('productsTable'); tbody.innerHTML=''; list.forEach(p=>{ const tr=document.createElement('tr'); tr.innerHTML=<td>${p.name}</td><td>${p.price}</td><td>${p.stock}</td><td><button class='btn ghost' data-id='${p.id}' data-action='edit'>Edit</button> <button class='btn' data-id='${p.id}' data-action='sell'>Sell</button></td>; tbody.appendChild(tr); }); document.getElementById('newProduct').addEventListener('click', ()=>openProductForm()); tbody.querySelectorAll('button').forEach(b=>b.addEventListener('click', async ()=>{ const id=Number(b.dataset.id); if(b.dataset.action==='sell'){ const qty = Number(prompt('Quantity to sell', '1')); if(qty>0){ const prod = state.products.find(x=>x.id===id); if(prod){ prod.stock = Math.max(0, prod.stock-qty); saveState(); renderProducts(); alert('Sale recorded (local). Implement server-side sales recording for proper accounting.'); } } } })); }
    async function renderSections(){ const list=await api.getSections(); const tbody=document.getElementById('sectionsTable'); tbody.innerHTML=''; list.forEach(s=>{ const tr=document.createElement('tr'); tr.innerHTML=<td>${s.name}</td><td>${s.desc}</td><td><button class='btn ghost' data-id='${s.id}'>Edit</button></td>; tbody.appendChild(tr); }); document.getElementById('newSection').addEventListener('click', ()=>openSectionForm()); }

    function renderReports(){ const el = document.createElement('div'); el.className='card'; el.innerHTML = '<strong>Reports</strong><div class="small" style="margin-top:10px">Simple exports: click Export to download JSON for backup or to import into your PHP backend.</div><div style="margin-top:12px"><button id="exportJson" class="btn ghost">Export JSON</button> <button id="importJson" class="btn ghost">Import JSON</button></div>'; setTimeout(()=>{ document.getElementById('exportJson').addEventListener('click', ()=>{ const blob = new Blob([JSON.stringify(state,null,2)],{type:'application/json'}); const a=document.createElement('a'); a.href=URL.createObjectURL(blob); a.download='gym_backup.json'; a.click(); }); document.getElementById('importJson').addEventListener('click', ()=>{ const inp = document.createElement('input'); inp.type='file'; inp.accept='application/json'; inp.onchange = ()=>{ const f = inp.files[0]; const reader = new FileReader(); reader.onload = ()=>{ try{ const data = JSON.parse(reader.result); Object.assign(state, data); saveState(); alert('Imported. Reloading...'); location.reload(); }catch(e){alert('Invalid file')} }; reader.readAsText(f); }; inp.click(); }); },50); return el; }

    // ---------- Forms (modals) ----------
    function openQuickAdd(section){ if(section==='members') openMemberForm(); if(section==='memberships') openMembershipForm(); if(section==='coaches') openCoachForm(); if(section==='products') openProductForm(); if(section==='sections') openSectionForm(); }

    function createModal(html){ const root=document.getElementById('modalRoot'); const wrap=document.createElement('div'); wrap.style.position='fixed'; wrap.style.inset='0'; wrap.style.display='flex'; wrap.style.alignItems='center'; wrap.style.justifyContent='center'; wrap.style.background='rgba(1,6,12,0.6)'; wrap.innerHTML = <div style='width:720px;max-width:96%;'>${html}</div>; root.appendChild(wrap); wrap.addEventListener('click', (e)=>{ if(e.target===wrap){ root.removeChild(wrap); } }); return {wrap, close: ()=> root.removeChild(wrap)} }

    function openMemberForm(id){ const memberships=state.memberships; const coaches=state.coaches; let member = id ? state.members.find(m=>m.id===id) : {name:'',phone:'',membershipId: memberships[0]?.id || null, coachId: coaches[0]?.id || null, joined: new Date().toISOString().slice(0,10)};
      const html = <div class='card' style='padding:20px'><h3>${id?'Edit':'New'} Member</h3><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Full name</label><input id='m_name' value='${member.name||''}'></div><div class='field'><label class='small'>Phone</label><input id='m_phone' value='${member.phone||''}'></div></div><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Membership</label><select id='m_membership'>${memberships.map(p=><option value='${p.id}' ${p.id===member.membershipId?'selected':''}>${p.title} - $${p.price}</option>).join('')}</select></div><div class='field'><label class='small'>Coach</label><select id='m_coach'>${coaches.map(c=><option value='${c.id}' ${c.id===member.coachId?'selected':''}>${c.name} (${c.specialty})</option>).join('')}</select></div></div><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Joined</label><input id='m_joined' type='date' value='${member.joined||''}'></div></div><div style='margin-top:14px'><button id='saveMember' class='btn primary'>Save</button> <button id='cancel' class='btn ghost'>Cancel</button></div></div>;
      const modal = createModal(html);
      document.getElementById('cancel').addEventListener('click', ()=>modal.close());
      document.getElementById('saveMember').addEventListener('click', async ()=>{
        const payload = { name: document.getElementById('m_name').value.trim(), phone: document.getElementById('m_phone').value.trim(), membershipId: Number(document.getElementById('m_membership').value), coachId: Number(document.getElementById('m_coach').value), joined: document.getElementById('m_joined').value };
        if(!payload.name){ alert('Name required'); return; }
        if(id){ await api.updateMember(id,payload); } else { await api.addMember(payload); }
        modal.close(); renderMembers();
      });
    }

    function openMembershipForm(){ const html = <div class='card' style='padding:20px'><h3>New Membership Plan</h3><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Title</label><input id='p_title'></div><div class='field'><label class='small'>Duration (days)</label><input id='p_duration' type='number' value='30'></div></div><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Price</label><input id='p_price' type='number' value='0'></div></div><div style='margin-top:14px'><button id='savePlan' class='btn primary'>Save</button> <button id='cancelPlan' class='btn ghost'>Cancel</button></div></div>;
      const modal = createModal(html);
      document.getElementById('cancelPlan').addEventListener('click', ()=>modal.close());
      document.getElementById('savePlan').addEventListener('click', async ()=>{ const payload={ title:document.getElementById('p_title').value.trim(), duration:Number(document.getElementById('p_duration').value), price:Number(document.getElementById('p_price').value)}; if(!payload.title){alert('Title required');return} await api.addMembership(payload); modal.close(); renderMemberships(); });
    }

    function openCoachForm(){ const html=<div class='card' style='padding:20px'><h3>New Coach</h3><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Name</label><input id='c_name'></div><div class='field'><label class='small'>Specialty</label><input id='c_specialty'></div></div><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Phone</label><input id='c_phone'></div></div><div style='margin-top:14px'><button id='saveCoach' class='btn primary'>Save</button> <button id='cancelCoach' class='btn ghost'>Cancel</button></div></div>; const modal=createModal(html); document.getElementById('cancelCoach').addEventListener('click',()=>modal.close()); document.getElementById('saveCoach').addEventListener('click',async ()=>{ const payload={name:document.getElementById('c_name').value.trim(),specialty:document.getElementById('c_specialty').value.trim(),phone:document.getElementById('c_phone').value.trim()}; if(!payload.name){alert('Name required');return} await api.addCoach(payload); modal.close(); renderCoaches(); }); }

    function openProductForm(){ const html=<div class='card' style='padding:20px'><h3>New Product</h3><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Name</label><input id='pr_name'></div><div class='field'><label class='small'>Price</label><input id='pr_price' type='number' value='0'></div></div><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Stock</label><input id='pr_stock' type='number' value='0'></div></div><div style='margin-top:14px'><button id='saveProd' class='btn primary'>Save</button> <button id='cancelProd' class='btn ghost'>Cancel</button></div></div>; const modal=createModal(html); document.getElementById('cancelProd').addEventListener('click',()=>modal.close()); document.getElementById('saveProd').addEventListener('click',async ()=>{ const payload={name:document.getElementById('pr_name').value.trim(),price:Number(document.getElementById('pr_price').value),stock:Number(document.getElementById('pr_stock').value)}; if(!payload.name){alert('Name required');return} await api.addProduct(payload); modal.close(); renderProducts(); }); }

    function openSectionForm(){ const html=<div class='card' style='padding:20px'><h3>New Section</h3><div style='margin-top:12px' class='form-row'><div class='field'><label class='small'>Name</label><input id='s_name'></div><div class='field'><label class='small'>Description</label><input id='s_desc'></div></div><div style='margin-top:14px'><button id='saveSec' class='btn primary'>Save</button> <button id='cancelSec' class='btn ghost'>Cancel</button></div></div>; const modal=createModal(html); document.getElementById('cancelSec').addEventListener('click',()=>modal.close()); document.getElementById('saveSec').addEventListener('click',async ()=>{ const payload={name:document.getElementById('s_name').value.trim(),desc:document.getElementById('s_desc').value.trim()}; if(!payload.name){alert('Name required');return} await api.addSection(payload); modal.close(); renderSections(); }); }

    function renderActiveList(){ const active = document.querySelector('#nav button.active').dataset.section; renderSection(active); }

    // ---------- App init ----------
    loadState(); showSection('dashboard');

    // ---------- SQL schema and API hints (for your PHP backend) ----------
    /*
    Suggested MySQL tables:

    CREATE TABLE memberships (
      id INT AUTO_INCREMENT PRIMARY KEY,
      title VARCHAR(100) NOT NULL,
      duration_days INT NOT NULL,
      price DECIMAL(8,2) NOT NULL
    );

    CREATE TABLE coaches (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(150) NOT NULL,
      specialty VARCHAR(100),
      phone VARCHAR(50)
    );

    CREATE TABLE sections (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(100) NOT NULL,
      description TEXT
    );

    CREATE TABLE products (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(150) NOT NULL,
      price DECIMAL(10,2) NOT NULL,
      stock INT DEFAULT 0
    );

    CREATE TABLE members (
      id INT AUTO_INCREMENT PRIMARY KEY,
      name VARCHAR(200) NOT NULL,
      phone VARCHAR(60),
      membership_id INT,
      coach_id INT,
      joined DATE,
      FOREIGN KEY (membership_id) REFERENCES memberships(id),
      FOREIGN KEY (coach_id) REFERENCES coaches(id)
    );

    For sales/transactions create a sales table that references products and members.
    */

    /*
    API endpoints your PHP should implement (examples):
    GET /api/members.php -> list members as JSON
    POST /api/members.php -> create member (body JSON)
    PUT /api/members.php?id=123 -> update member
    DELETE /api/members.php?id=123 -> delete member

    same pattern for /api/memberships.php, /api/coaches.php, /api/products.php, /api/sections.php

    Response format: JSON with success flag and data.
    */

  </script>
</body>
</html>