<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Beauty Services Directory — Admin Panel</title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root{--bg:#f7f2f4;--card:#fff;--sb:#f2edef;--hov:#fdf8fa;--br:#e6d8de;--brl:#f2e8ec;--rose:#c8556e;--rl:#e0849a;--rx:#fceaee;--rd:#a83858;--gold:#c4883e;--gx:#fdf3e6;--blush:#c06888;--bx2:#fdedf3;--sage:#4e9070;--sx:#e8f5ee;--t1:#28181e;--t2:#624450;--t3:#a07888;--sw:256px;--hh:66px;--r:13px;--rs:8px;--sh:0 2px 10px rgba(160,80,100,.08);--sh2:0 4px 22px rgba(160,80,100,.13);}
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'DM Sans',sans-serif;background:var(--bg);color:var(--t1);display:flex;min-height:100vh;}
.sb{width:var(--sw);background:var(--sb);border-right:1.5px solid var(--br);display:flex;flex-direction:column;position:fixed;top:0;left:0;height:100vh;z-index:200;box-shadow:2px 0 16px rgba(160,80,100,.06);}
.sb-logo{padding:22px 20px 16px;border-bottom:1.5px solid var(--br);background:#fff;}
.sb-logo-row{display:flex;align-items:center;gap:11px;}
.sb-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--rose),var(--blush));border-radius:12px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:17px;box-shadow:0 3px 12px rgba(200,85,110,.3);flex-shrink:0;}
.sb-name{font-family:'Cormorant Garamond',serif;font-size:15px;font-weight:600;color:var(--t1);line-height:1.3;}
.sb-tag{font-size:9px;color:var(--t3);letter-spacing:.1em;text-transform:uppercase;margin-top:1px;}
.sb-nav{flex:1;padding:12px 10px;overflow-y:auto;}
.sb-sec{font-size:9.5px;color:var(--t3);letter-spacing:.13em;text-transform:uppercase;padding:13px 12px 4px;font-weight:600;}
.sb-item{display:flex;align-items:center;gap:10px;padding:9px 13px;border-radius:var(--rs);color:var(--t2);cursor:pointer;transition:all .16s;margin-bottom:1px;font-size:13px;text-decoration:none;}
.sb-item:hover{background:var(--rx);color:var(--rd);}
.sb-item.on{background:linear-gradient(135deg,var(--rx),var(--bx2));color:var(--rd);font-weight:500;box-shadow:0 2px 6px rgba(200,85,110,.1);}
.sb-item.on .sbi{color:var(--rose);}
.sbi{width:16px;text-align:center;font-size:13px;flex-shrink:0;}
.sb-badge{margin-left:auto;background:var(--rose);color:#fff;font-size:9.5px;font-weight:700;padding:1.5px 6px;border-radius:20px;min-width:18px;text-align:center;}
.sb-badge.g{background:var(--gold);}
.sb-badge.b{background:var(--blush);}
.sb-user{padding:13px 15px;border-top:1.5px solid var(--br);background:#fff;display:flex;align-items:center;gap:9px;}
.sb-av{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--rl),var(--blush));display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;color:#fff;flex-shrink:0;}
.sb-un{font-size:12.5px;font-weight:600;color:var(--t1);}
.sb-ur{font-size:10.5px;color:var(--t3);}
.mn{margin-left:var(--sw);flex:1;display:flex;flex-direction:column;}
.tb{height:var(--hh);background:#fff;border-bottom:1.5px solid var(--br);display:flex;align-items:center;padding:0 26px;gap:14px;position:sticky;top:0;z-index:100;box-shadow:var(--sh);}
.tb-title{font-family:'Cormorant Garamond',serif;font-size:20px;font-weight:600;color:var(--t1);}
.tb-bc{display:flex;align-items:center;gap:5px;font-size:11.5px;color:var(--t3);}
.tb-bc .cur{color:var(--rose);}
.tb-search{flex:1;max-width:320px;position:relative;}
.tb-search input{width:100%;background:var(--bg);border:1.5px solid var(--br);border-radius:var(--rs);padding:8px 13px 8px 35px;font-size:12.5px;font-family:'DM Sans',sans-serif;color:var(--t1);outline:none;transition:border-color .18s;}
.tb-search input:focus{border-color:var(--rl);background:#fff;}
.tb-search input::placeholder{color:var(--t3);}
.tb-search .si{position:absolute;left:11px;top:50%;transform:translateY(-50%);color:var(--t3);font-size:12px;}
.tb-r{margin-left:auto;display:flex;align-items:center;gap:7px;}
.tb-btn{width:36px;height:36px;border-radius:var(--rs);background:var(--bg);border:1.5px solid var(--br);color:var(--t2);display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:13px;transition:all .16s;position:relative;}
.tb-btn:hover{background:var(--rx);color:var(--rose);border-color:var(--rl);}
.nd{position:absolute;top:6px;right:6px;width:6px;height:6px;border-radius:50%;background:var(--rose);border:2px solid #fff;}
.btn-p{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:linear-gradient(135deg,var(--rose),var(--rd));color:#fff;border:none;border-radius:var(--rs);font-size:12.5px;font-weight:500;cursor:pointer;font-family:'DM Sans',sans-serif;transition:all .18s;box-shadow:0 3px 10px rgba(200,85,110,.28);}
.btn-p:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(200,85,110,.38);}
.mob-tog{display:none;width:36px;height:36px;background:var(--bg);border:1.5px solid var(--br);border-radius:var(--rs);color:var(--t2);align-items:center;justify-content:center;cursor:pointer;font-size:15px;}
.ct{padding:24px 26px;flex:1;}
.ph{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:20px;}
.ph-h{font-family:'Cormorant Garamond',serif;font-size:28px;font-weight:600;color:var(--t1);}
.ph-h span{color:var(--rose);}
.ph-s{font-size:12.5px;color:var(--t3);margin-top:4px;}
.sg{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.sc{background:#fff;border:1.5px solid var(--br);border-radius:var(--r);padding:18px 20px;position:relative;overflow:hidden;transition:transform .18s,box-shadow .18s;box-shadow:var(--sh);}
.sc:hover{transform:translateY(-2px);box-shadow:var(--sh2);}
.sc::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:13px 13px 0 0;}
.sc.r::before{background:linear-gradient(90deg,var(--rose),var(--rl));}
.sc.g::before{background:linear-gradient(90deg,var(--gold),#e0a860);}
.sc.b::before{background:linear-gradient(90deg,var(--blush),#e0a0bc);}
.sc.s::before{background:linear-gradient(90deg,var(--sage),#80c0a0);}
.sc-h{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:12px;}
.sc-ico{width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:15px;}
.sc-ico.r{background:var(--rx);color:var(--rose);}
.sc-ico.g{background:var(--gx);color:var(--gold);}
.sc-ico.b{background:var(--bx2);color:var(--blush);}
.sc-ico.s{background:var(--sx);color:var(--sage);}
.tr{font-size:10.5px;font-weight:600;display:flex;align-items:center;gap:2px;padding:2px 7px;border-radius:20px;}
.tr.u{background:var(--sx);color:var(--sage);}
.tr.d{background:var(--rx);color:var(--rose);}
.sc-val{font-family:'Cormorant Garamond',serif;font-size:36px;font-weight:600;line-height:1;color:var(--t1);margin-bottom:3px;}
.sc-lbl{font-size:11.5px;color:var(--t3);}
.g2{display:grid;grid-template-columns:1fr 360px;gap:18px;margin-bottom:18px;}
.geq{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px;}
.pn{background:#fff;border:1.5px solid var(--br);border-radius:var(--r);overflow:hidden;box-shadow:var(--sh);}
.pn-h{display:flex;align-items:center;justify-content:space-between;padding:15px 20px;border-bottom:1.5px solid var(--br);background:#fdfbfc;}
.pn-t{font-family:'Cormorant Garamond',serif;font-size:16px;font-weight:600;color:var(--t1);}
.pn-a{font-size:11.5px;color:var(--rose);cursor:pointer;font-weight:500;}
.pn-a:hover{color:var(--rd);}
.tw{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:13px;}
thead th{padding:9px 16px;text-align:left;font-size:10px;font-weight:600;color:var(--t3);letter-spacing:.08em;text-transform:uppercase;background:#faf5f7;border-bottom:1.5px solid var(--br);}
tbody tr{border-bottom:1px solid var(--brl);transition:background .12s;cursor:pointer;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:var(--hov);}
tbody td{padding:12px 16px;color:var(--t2);vertical-align:middle;}
.t1{color:var(--t1);font-weight:500;}
.bx{display:inline-flex;align-items:center;gap:4px;font-size:10.5px;font-weight:600;padding:3px 9px;border-radius:20px;}
.bx::before{content:'';width:5px;height:5px;border-radius:50%;flex-shrink:0;}
.bx-ok{background:var(--sx);color:var(--sage);border:1px solid #b0dcc0;}
.bx-ok::before{background:var(--sage);}
.bx-pn{background:var(--gx);color:var(--gold);border:1px solid #e8c888;}
.bx-pn::before{background:var(--gold);}
.bx-rj{background:var(--rx);color:var(--rose);border:1px solid #f0b0c0;}
.bx-rj::before{background:var(--rose);}
.bx-fl{background:var(--bx2);color:var(--blush);border:1px solid #ecc0d4;}
.bx-fl::before{background:var(--blush);}
.cav{display:flex;align-items:center;gap:9px;}
.av{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:10.5px;font-weight:700;flex-shrink:0;}
.av-r{background:var(--rx);color:var(--rose);}
.av-g{background:var(--gx);color:var(--gold);}
.av-b{background:var(--bx2);color:var(--blush);}
.av-s{background:var(--sx);color:var(--sage);}
.bta{padding:4px 11px;background:var(--sx);color:var(--sage);border:1.5px solid #b8dcc8;border-radius:6px;font-size:11px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:500;transition:all .16s;}
.bta:hover{background:#d4eedc;}
.btr{padding:4px 11px;margin-left:5px;background:var(--rx);color:var(--rose);border:1.5px solid #f0b8c4;border-radius:6px;font-size:11px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:500;transition:all .16s;}
.btr:hover{background:#f8d4dc;}
.tabs{display:flex;gap:2px;padding:0 12px;background:#faf5f7;border-bottom:1.5px solid var(--br);}
.tab{padding:10px 14px;font-size:12.5px;color:var(--t3);cursor:pointer;border-bottom:2.5px solid transparent;transition:all .16s;white-space:nowrap;}
.tab:hover{color:var(--t2);}
.tab.on{color:var(--rose);border-bottom-color:var(--rose);font-weight:500;}
.stars{color:var(--gold);font-size:11.5px;letter-spacing:.5px;}
.aif{display:inline-flex;align-items:center;gap:4px;font-size:9.5px;font-weight:600;padding:2px 7px;border-radius:20px;background:var(--bx2);color:var(--blush);border:1px solid #ecc0d4;}
.cp{display:inline-flex;align-items:center;gap:4px;font-size:11px;padding:3px 8px;border-radius:20px;background:var(--bg);color:var(--t2);border:1px solid var(--br);}
.ai-item{display:flex;gap:12px;padding:12px 18px;border-bottom:1px solid var(--brl);transition:background .12s;}
.ai-item:last-child{border-bottom:none;}
.ai-item:hover{background:var(--hov);}
.ai-dot{width:31px;height:31px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0;margin-top:1px;}
.ai-msg{font-size:12.5px;color:var(--t2);line-height:1.5;margin-bottom:2px;}
.ai-msg strong{color:var(--t1);}
.ai-time{font-size:11px;color:var(--t3);}
.donut-wrap{display:flex;align-items:center;gap:22px;padding:16px 20px;}
.leg-item{display:flex;align-items:center;gap:8px;padding:3.5px 0;}
.leg-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0;}
.leg-lbl{font-size:12.5px;color:var(--t2);flex:1;}
.leg-val{font-size:12.5px;font-weight:600;color:var(--t1);}
.pr-row{display:flex;align-items:center;gap:10px;padding:9px 20px;border-bottom:1px solid var(--brl);}
.pr-row:last-child{border-bottom:none;}
.pr-lbl{font-size:12.5px;color:var(--t2);width:84px;flex-shrink:0;}
.pr-bg{flex:1;height:5px;background:var(--bg);border-radius:10px;overflow:hidden;border:1px solid var(--br);}
.pr-fill{height:100%;border-radius:10px;}
.pr-pct{font-size:11.5px;color:var(--t3);width:30px;text-align:right;}
.map-ph{height:165px;background:#faf2f5;position:relative;overflow:hidden;}
.map-grid{position:absolute;inset:0;background-image:linear-gradient(var(--br) 1px,transparent 1px),linear-gradient(90deg,var(--br) 1px,transparent 1px);background-size:26px 26px;opacity:.55;}
.map-pins{position:absolute;inset:0;}
.mp{position:absolute;transform:translate(-50%,-100%);}
.pi{width:26px;height:26px;border-radius:50% 50% 50% 0;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(160,80,100,.25);}
.pi span{transform:rotate(45deg);font-size:11px;}
.pi-r{background:var(--rose);}
.pi-g{background:var(--gold);}
.pi-b{background:var(--blush);}
.map-lbl{font-size:10.5px;color:var(--t3);position:absolute;bottom:8px;right:12px;}
.qa-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:9px;padding:13px;}
.qa{background:var(--bg);border:1.5px solid var(--br);border-radius:9px;padding:14px 8px;cursor:pointer;transition:all .16s;text-align:center;}
.qa:hover{border-color:var(--rl);background:var(--rx);transform:translateY(-1px);}
.qa-ico{font-size:20px;margin-bottom:6px;}
.qa-lbl{font-size:11px;color:var(--t3);line-height:1.4;}
.gc{display:flex;align-items:center;gap:11px;padding:10px 13px;border-radius:8px;margin-bottom:7px;}
.gc.ok{background:var(--sx);border:1px solid #b8dcc8;}
.gc.wn{background:var(--gx);border:1px solid #e8c888;}
.gc-lbl{font-size:12.5px;color:var(--t1);font-weight:500;}
.gc-sub{font-size:10.5px;color:var(--t3);}
::-webkit-scrollbar{width:5px;height:5px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:var(--br);border-radius:10px;}
@keyframes fu{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.sc{animation:fu .32s ease forwards;}
.sc:nth-child(1){animation-delay:.03s}.sc:nth-child(2){animation-delay:.07s}.sc:nth-child(3){animation-delay:.11s}.sc:nth-child(4){animation-delay:.15s}
.pn{animation:fu .38s ease forwards;}
@media(max-width:1100px){.sg{grid-template-columns:repeat(2,1fr)}.g2{grid-template-columns:1fr}}
@media(max-width:768px){.sb{transform:translateX(-100%)}.sb.open{transform:translateX(0)}.mn{margin-left:0}.mob-tog{display:flex}.sg{grid-template-columns:1fr 1fr}.geq{grid-template-columns:1fr}.ct{padding:14px}}
</style>
</head>
<body>

<aside class="sb" id="sb">
  <div class="sb-logo">
    <div class="sb-logo-row">
      <div class="sb-icon">✦</div>
      <div>
        <div class="sb-name">Beauty Services Directory</div>
        <div class="sb-tag">Admin Dashboard · UK</div>
      </div>
    </div>
  </div>
  <nav class="sb-nav">
    <div class="sb-sec">Main</div>
    <a class="sb-item on" onclick="sp('dashboard')"><span class="sbi"><i class="fas fa-th-large"></i></span>Dashboard</a>
    <div class="sb-sec">Directory</div>
    <a class="sb-item" onclick="sp('directory')"><span class="sbi"><i class="fas fa-map-marker-alt"></i></span>Directory</a>
    <a class="sb-item" onclick="sp('business-profiles')"><span class="sbi"><i class="fas fa-store"></i></span>Business Profiles<span class="sb-badge g">8</span></a>
    <div class="sb-sec">Reviews</div>
    <a class="sb-item" onclick="sp('review-system')"><span class="sbi"><i class="fas fa-star"></i></span>Review System</a>
    <a class="sb-item" onclick="sp('ai-moderation')"><span class="sbi"><i class="fas fa-robot"></i></span>AI Moderation<span class="sb-badge b">5</span></a>
    <div class="sb-sec">Users</div>
    <a class="sb-item" onclick="sp('clients')"><span class="sbi"><i class="fas fa-users"></i></span>Clients</a>
    <a class="sb-item" onclick="sp('providers')"><span class="sbi"><i class="fas fa-cut"></i></span>Service Providers<span class="sb-badge">14</span></a>
    <a class="sb-item" onclick="sp('authentication')"><span class="sbi"><i class="fas fa-lock"></i></span>Authentication</a>
    <div class="sb-sec">Compliance</div>
    <a class="sb-item" onclick="sp('gdpr')"><span class="sbi"><i class="fas fa-shield-alt"></i></span>GDPR & Data Protection</a>
  </nav>
  <div class="sb-user">
    <div class="sb-av">AD</div>
    <div style="flex:1"><div class="sb-un">Administrator</div><div class="sb-ur">Platform Owner</div></div>
    <i class="fas fa-sign-out-alt" style="color:var(--t3);cursor:pointer;font-size:13px"></i>
  </div>
</aside>

<main class="mn">
  <div class="tb">
    <div class="mob-tog" onclick="document.getElementById('sb').classList.toggle('open')"><i class="fas fa-bars"></i></div>
    <div style="display:flex;flex-direction:column;gap:1px">
      <div class="tb-title" id="tb-title">Dashboard</div>
      <div class="tb-bc"><span>Admin Panel</span><span>›</span><span class="cur" id="tb-crumb">Overview</span></div>
    </div>
    <div class="tb-search"><i class="fas fa-search si"></i><input type="text" placeholder="Search listings, users, reviews…"></div>
    <div class="tb-r">
      <div class="tb-btn"><i class="fas fa-bell"></i><div class="nd"></div></div>
      <div class="tb-btn"><i class="fas fa-download"></i></div>
      <button class="btn-p" onclick="sp('business-profiles')"><i class="fas fa-plus"></i> New Listing</button>
    </div>
  </div>

  <div class="ct" id="ct">

    <!-- DASHBOARD -->
    <div id="pg-dashboard">
      <div class="ph">
        <div><div class="ph-h">Admin <span>Overview</span></div><div class="ph-s">Beauty Services Directory — London, UK &nbsp;·&nbsp; Phase 1 Live</div></div>
        <div style="background:#fff;border:1.5px solid var(--br);border-radius:var(--rs);padding:7px 14px;font-size:11.5px;color:var(--t3);box-shadow:var(--sh)"><i class="fas fa-calendar-alt" style="color:var(--rose);margin-right:5px"></i>Last 30 days</div>
      </div>
      <div class="sg">
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-store"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 12%</div></div><div class="sc-val">284</div><div class="sc-lbl">Active Listings</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-users"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 8%</div></div><div class="sc-val">1,842</div><div class="sc-lbl">Registered Users</div></div>
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-star"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 24%</div></div><div class="sc-val">6,391</div><div class="sc-lbl">Total Reviews</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-clock"></i></div><div class="tr d"><i class="fas fa-arrow-down"></i> 3%</div></div><div class="sc-val">22</div><div class="sc-lbl">Pending Actions</div></div>
      </div>
      <div class="g2">
        <div class="pn">
          <div class="pn-h"><div class="pn-t">Business Profiles — Pending Approval</div><span class="pn-a" onclick="sp('business-profiles')">View all →</span></div>
          <div class="tabs"><div class="tab on">All (8)</div><div class="tab">New (5)</div><div class="tab">Re-submissions (3)</div></div>
          <div class="tw"><table>
            <thead><tr><th>Business Name</th><th>Category</th><th>Location</th><th>Submitted</th><th>Actions</th></tr></thead>
            <tbody>
              <tr><td><div class="cav"><div class="av av-r">LG</div><div><div class="t1">Lux Glow Studio</div><div style="font-size:10.5px;color:var(--t3)">Amira Hassan · Freelancer</div></div></div></td><td><span class="cp">💅 Nails</span></td><td>Shoreditch, E1</td><td style="color:var(--t3);font-size:11.5px">2h ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
              <tr><td><div class="cav"><div class="av av-g">BV</div><div><div class="t1">Bloom & Veil Bridal</div><div style="font-size:10.5px;color:var(--t3)">Chloe Rivers · Salon</div></div></div></td><td><span class="cp">💄 Makeup</span></td><td>Mayfair, W1</td><td style="color:var(--t3);font-size:11.5px">5h ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
              <tr><td><div class="cav"><div class="av av-b">TH</div><div><div class="t1">The Hair Atelier</div><div style="font-size:10.5px;color:var(--t3)">Niamh O'Connor · Salon</div></div></div></td><td><span class="cp">✂️ Hair</span></td><td>Camden, NW1</td><td style="color:var(--t3);font-size:11.5px">1d ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
              <tr><td><div class="cav"><div class="av av-s">SR</div><div><div class="t1">Serenity Spa & Brows</div><div style="font-size:10.5px;color:var(--t3)">Fatima Malik · Freelancer</div></div></div></td><td><span class="cp">🌿 Wellness</span></td><td>Kensington, W8</td><td style="color:var(--t3);font-size:11.5px">2d ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
            </tbody>
          </table></div>
        </div>
        <div style="display:flex;flex-direction:column;gap:16px">
          <div class="pn">
            <div class="pn-h"><div class="pn-t">Listings by Category</div></div>
            <div class="donut-wrap">
              <svg width="104" height="104" viewBox="0 0 104 104">
                <circle cx="52" cy="52" r="38" fill="none" stroke="#f0e4ea" stroke-width="17"/>
                <circle cx="52" cy="52" r="38" fill="none" stroke="var(--rose)"  stroke-width="17" stroke-dasharray="83.5 155.7" stroke-dashoffset="0"      transform="rotate(-90 52 52)"/>
                <circle cx="52" cy="52" r="38" fill="none" stroke="var(--gold)"  stroke-width="17" stroke-dasharray="59.7 179.5" stroke-dashoffset="-83.5" transform="rotate(-90 52 52)"/>
                <circle cx="52" cy="52" r="38" fill="none" stroke="var(--blush)" stroke-width="17" stroke-dasharray="47.7 191.5" stroke-dashoffset="-143.2" transform="rotate(-90 52 52)"/>
                <circle cx="52" cy="52" r="38" fill="none" stroke="var(--sage)"  stroke-width="17" stroke-dasharray="47.7 191.5" stroke-dashoffset="-190.9" transform="rotate(-90 52 52)"/>
                <text x="52" y="49" text-anchor="middle" fill="var(--t1)" font-size="13" font-family="Cormorant Garamond,serif" font-weight="600">284</text>
                <text x="52" y="60" text-anchor="middle" fill="var(--t3)" font-size="7.5" font-family="DM Sans,sans-serif">listings</text>
              </svg>
              <div style="flex:1">
                <div class="leg-item"><div class="leg-dot" style="background:var(--rose)"></div><div class="leg-lbl">Hair</div><div class="leg-val">35%</div></div>
                <div class="leg-item"><div class="leg-dot" style="background:var(--gold)"></div><div class="leg-lbl">Nails</div><div class="leg-val">25%</div></div>
                <div class="leg-item"><div class="leg-dot" style="background:var(--blush)"></div><div class="leg-lbl">Makeup</div><div class="leg-val">20%</div></div>
                <div class="leg-item"><div class="leg-dot" style="background:var(--sage)"></div><div class="leg-lbl">Skincare</div><div class="leg-val">20%</div></div>
              </div>
            </div>
          </div>
          <div class="pn">
            <div class="pn-h"><div class="pn-t">Quick Actions</div></div>
            <div class="qa-grid">
              <div class="qa" onclick="sp('business-profiles')"><div class="qa-ico">✅</div><div class="qa-lbl">Approve<br>Profiles</div></div>
              <div class="qa" onclick="sp('ai-moderation')"><div class="qa-ico">🤖</div><div class="qa-lbl">AI<br>Moderation</div></div>
              <div class="qa" onclick="sp('review-system')"><div class="qa-ico">⭐</div><div class="qa-lbl">Review<br>Queue</div></div>
              <div class="qa" onclick="sp('clients')"><div class="qa-ico">👥</div><div class="qa-lbl">Manage<br>Clients</div></div>
              <div class="qa" onclick="sp('gdpr')"><div class="qa-ico">🛡️</div><div class="qa-lbl">GDPR<br>Requests</div></div>
              <div class="qa"><div class="qa-ico">📊</div><div class="qa-lbl">Export<br>Report</div></div>
            </div>
          </div>
        </div>
      </div>
      <div class="pn" style="margin-bottom:18px">
        <div class="pn-h"><div class="pn-t">Review System — Moderation Queue</div><span class="pn-a" onclick="sp('review-system')">View all →</span></div>
        <div class="tw"><table>
          <thead><tr><th>Reviewer</th><th>Business</th><th>Rating</th><th>Review Text</th><th>Proof Attached</th><th>AI Flag</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td><div class="cav"><div class="av av-r">JW</div><span class="t1" style="margin-left:7px">Jessica W.</span></div></td><td>Lux Glow Studio</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.8</span></td><td style="color:var(--t3);font-size:12px;max-width:160px">Absolutely loved the service…</td><td><span class="bx bx-ok">📎 Yes</span></td><td><span class="bx bx-ok">Clean</span></td><td><span class="bx bx-ok">Approved</span></td></tr>
            <tr><td><div class="cav"><div class="av av-b">AM</div><span class="t1" style="margin-left:7px">Aisha M.</span></div></td><td>The Hair Atelier</td><td><span class="stars" style="color:#d4b0bc">★★☆☆☆</span> <span style="font-size:11.5px;color:var(--t3);font-weight:600">2.1</span></td><td style="color:var(--t3);font-size:12px;max-width:160px">Terrible service, so rude…</td><td><span class="bx bx-pn">— No</span></td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Abusive</span></td><td><span class="bx bx-fl">Flagged</span></td></tr>
            <tr><td><div class="cav"><div class="av av-g">PK</div><span class="t1" style="margin-left:7px">Priya K.</span></div></td><td>Bloom & Veil</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">5.0</span></td><td style="color:var(--t3);font-size:12px;max-width:160px">Perfect bridal makeup, cried…</td><td><span class="bx bx-ok">📎 Yes</span></td><td><span class="bx bx-ok">Clean</span></td><td><span class="bx bx-pn">Pending</span></td></tr>
            <tr><td><div class="cav"><div class="av av-s">LB</div><span class="t1" style="margin-left:7px">Lauren B.</span></div></td><td>Serenity Spa</td><td><span class="stars" style="color:#d4b0bc">★☆☆☆☆</span> <span style="font-size:11.5px;color:var(--t3);font-weight:600">1.0</span></td><td style="color:var(--t3);font-size:12px;max-width:160px">Buy our product! Visit www…</td><td><span class="bx bx-rj">— No</span></td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Spam</span></td><td><span class="bx bx-rj">Rejected</span></td></tr>
          </tbody>
        </table></div>
      </div>
      <div class="geq">
        <div class="pn">
          <div class="pn-h"><div class="pn-t">Directory — London Coverage</div><span class="pn-a">View map</span></div>
          <div class="map-ph">
            <div class="map-grid"></div>
            <div class="map-pins">
              <div class="mp" style="left:42%;top:55%"><div class="pi pi-r"><span>💅</span></div></div>
              <div class="mp" style="left:64%;top:37%"><div class="pi pi-g"><span>✂️</span></div></div>
              <div class="mp" style="left:28%;top:44%"><div class="pi pi-b"><span>💄</span></div></div>
              <div class="mp" style="left:55%;top:68%"><div class="pi pi-r"><span>🌿</span></div></div>
              <div class="mp" style="left:72%;top:58%"><div class="pi pi-g"><span>✂️</span></div></div>
              <div class="mp" style="left:50%;top:31%"><div class="pi pi-b"><span>💄</span></div></div>
            </div>
            <div class="map-lbl">London, UK · 284 active listings</div>
          </div>
          <div class="pr-row"><div class="pr-lbl">Central London</div><div class="pr-bg"><div class="pr-fill" style="width:72%;background:var(--rose)"></div></div><div class="pr-pct">72%</div></div>
          <div class="pr-row"><div class="pr-lbl">East London</div><div class="pr-bg"><div class="pr-fill" style="width:54%;background:var(--gold)"></div></div><div class="pr-pct">54%</div></div>
          <div class="pr-row"><div class="pr-lbl">North London</div><div class="pr-bg"><div class="pr-fill" style="width:38%;background:var(--blush)"></div></div><div class="pr-pct">38%</div></div>
          <div class="pr-row"><div class="pr-lbl">South London</div><div class="pr-bg"><div class="pr-fill" style="width:29%;background:var(--sage)"></div></div><div class="pr-pct">29%</div></div>
        </div>
        <div class="pn">
          <div class="pn-h"><div class="pn-t">Platform Activity</div><span class="pn-a">Refresh</span></div>
          <div class="ai-item"><div class="ai-dot" style="background:var(--sx);color:var(--sage)"><i class="fas fa-check"></i></div><div><div class="ai-msg"><strong>Lux Glow Studio</strong> profile approved and live in directory.</div><div class="ai-time">3 min ago</div></div></div>
          <div class="ai-item"><div class="ai-dot" style="background:var(--bx2);color:var(--blush)"><i class="fas fa-robot"></i></div><div><div class="ai-msg">AI flagged review from <strong>@aisha_m</strong> — abusive language.</div><div class="ai-time">12 min ago</div></div></div>
          <div class="ai-item"><div class="ai-dot" style="background:var(--gx);color:var(--gold)"><i class="fas fa-user-plus"></i></div><div><div class="ai-msg"><strong>Chloe Rivers</strong> registered as Service Provider.</div><div class="ai-time">38 min ago</div></div></div>
          <div class="ai-item"><div class="ai-dot" style="background:var(--rx);color:var(--rose)"><i class="fas fa-star"></i></div><div><div class="ai-msg"><strong>47 new reviews</strong> submitted — 3 pending moderation.</div><div class="ai-time">1h ago</div></div></div>
          <div class="ai-item"><div class="ai-dot" style="background:var(--sx);color:var(--sage)"><i class="fas fa-shield-alt"></i></div><div><div class="ai-msg">GDPR deletion fulfilled for <strong>User #1028</strong>.</div><div class="ai-time">2h ago</div></div></div>
        </div>
      </div>
    </div>

    <!-- DIRECTORY -->
    <div id="pg-directory" style="display:none">
      <div class="ph"><div><div class="ph-h">Directory — <span>Location-Based Listings</span></div><div class="ph-s">Browse all beauty service listings. Clients search by location, service, and category. (US-01)</div></div><button class="btn-p"><i class="fas fa-plus"></i> Add Listing</button></div>
      <div class="sg">
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-map-marker-alt"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 12%</div></div><div class="sc-val">284</div><div class="sc-lbl">Active in Directory</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-search"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 18%</div></div><div class="sc-val">4,820</div><div class="sc-lbl">Searches This Month</div></div>
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-tags"></i></div></div><div class="sc-val">8</div><div class="sc-lbl">Service Categories</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-map"></i></div></div><div class="sc-val">12</div><div class="sc-lbl">London Zones Covered</div></div>
      </div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">All Directory Listings</div></div>
        <div class="tw"><table>
          <thead><tr><th>Business Name</th><th>Category</th><th>Location</th><th>Contact</th><th>Rating</th><th>Approval Status</th></tr></thead>
          <tbody>
            <tr><td><div class="cav"><div class="av av-g">BV</div><div><div class="t1">Bloom & Veil Bridal</div><div style="font-size:10.5px;color:var(--t3)">Salon · Est. 2019</div></div></div></td><td><span class="cp">💄 Makeup</span></td><td>Mayfair, W1</td><td style="color:var(--t3);font-size:12px">+44 20 7123 4567</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.97</span></td><td><span class="bx bx-ok">Approved</span></td></tr>
            <tr><td><div class="cav"><div class="av av-r">LG</div><div><div class="t1">Lux Glow Studio</div><div style="font-size:10.5px;color:var(--t3)">Freelancer</div></div></div></td><td><span class="cp">💅 Nails</span></td><td>Shoreditch, E1</td><td style="color:var(--t3);font-size:12px">+44 79 8800 1122</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.91</span></td><td><span class="bx bx-ok">Approved</span></td></tr>
            <tr><td><div class="cav"><div class="av av-b">TH</div><div><div class="t1">The Hair Atelier</div><div style="font-size:10.5px;color:var(--t3)">Salon</div></div></div></td><td><span class="cp">✂️ Hair</span></td><td>Camden, NW1</td><td style="color:var(--t3);font-size:12px">+44 20 3300 8899</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.88</span></td><td><span class="bx bx-ok">Approved</span></td></tr>
            <tr><td><div class="cav"><div class="av av-s">SR</div><div><div class="t1">Serenity Spa & Brows</div><div style="font-size:10.5px;color:var(--t3)">Freelancer</div></div></div></td><td><span class="cp">🌿 Wellness</span></td><td>Kensington, W8</td><td style="color:var(--t3);font-size:12px">+44 79 5500 3344</td><td><span class="stars">★★★★☆</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.76</span></td><td><span class="bx bx-pn">Pending</span></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- BUSINESS PROFILES -->
    <div id="pg-business-profiles" style="display:none">
      <div class="ph"><div><div class="ph-h">Business <span>Profiles</span> — Approval Queue</div><div class="ph-s">Admin reviews each provider submission before it goes live in the directory. (US-02, US-03)</div></div><button class="btn-p" style="background:linear-gradient(135deg,var(--sage),#3a7050)"><i class="fas fa-check-double"></i> Bulk Approve</button></div>
      <div class="sg">
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-hourglass-half"></i></div></div><div class="sc-val">8</div><div class="sc-lbl">Awaiting Approval</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-check-circle"></i></div></div><div class="sc-val">276</div><div class="sc-lbl">Approved Profiles</div></div>
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-times-circle"></i></div></div><div class="sc-val">14</div><div class="sc-lbl">Rejected Profiles</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-image"></i></div></div><div class="sc-val">1,240</div><div class="sc-lbl">Portfolio Images</div></div>
      </div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">Pending Submissions</div><span style="font-size:11.5px;background:var(--gx);color:var(--gold);padding:3px 10px;border-radius:20px;font-weight:600;border:1px solid #e8c888">8 awaiting review</span></div>
        <div class="tabs"><div class="tab on">All (8)</div><div class="tab">New (5)</div><div class="tab">Re-submissions (3)</div></div>
        <div class="tw"><table>
          <thead><tr><th>Business Name</th><th>Category</th><th>Location</th><th>Services</th><th>Images</th><th>Contact</th><th>Submitted</th><th>Actions</th></tr></thead>
          <tbody>
            <tr><td><div class="cav"><div class="av av-r">LG</div><div><div class="t1">Lux Glow Studio</div><div style="font-size:10.5px;color:var(--t3)">Amira Hassan</div></div></div></td><td><span class="cp">💅 Nails</span></td><td>Shoreditch, E1</td><td>5 services</td><td>8 photos</td><td style="color:var(--t3);font-size:12px">+44 79 8800 1122</td><td style="color:var(--t3);font-size:11.5px">2h ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
            <tr><td><div class="cav"><div class="av av-g">BV</div><div><div class="t1">Bloom & Veil Bridal</div><div style="font-size:10.5px;color:var(--t3)">Chloe Rivers</div></div></div></td><td><span class="cp">💄 Makeup</span></td><td>Mayfair, W1</td><td>8 services</td><td>14 photos</td><td style="color:var(--t3);font-size:12px">+44 20 7123 4567</td><td style="color:var(--t3);font-size:11.5px">5h ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
            <tr><td><div class="cav"><div class="av av-b">TH</div><div><div class="t1">The Hair Atelier</div><div style="font-size:10.5px;color:var(--t3)">Niamh O'Connor</div></div></div></td><td><span class="cp">✂️ Hair</span></td><td>Camden, NW1</td><td>10 services</td><td>20 photos</td><td style="color:var(--t3);font-size:12px">+44 20 3300 8899</td><td style="color:var(--t3);font-size:11.5px">1d ago</td><td><button class="bta">✓ Approve</button><button class="btr">✕ Reject</button></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- REVIEW SYSTEM -->
    <div id="pg-review-system" style="display:none">
      <div class="ph"><div><div class="ph-h">Review <span>System</span></div><div class="ph-s">Ratings (1–5), reviews, verified badges & optional proof attachments. (US-04, US-05, US-07)</div></div></div>
      <div class="sg">
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-star"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 24%</div></div><div class="sc-val">6,391</div><div class="sc-lbl">Total Reviews</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-check-circle"></i></div></div><div class="sc-val">5,840</div><div class="sc-lbl">Approved</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-clock"></i></div></div><div class="sc-val">134</div><div class="sc-lbl">Pending Review</div></div>
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-flag"></i></div></div><div class="sc-val">417</div><div class="sc-lbl">Rejected / Removed</div></div>
      </div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">All Reviews</div></div>
        <div class="tw"><table>
          <thead><tr><th>Reviewer</th><th>Business</th><th>Rating (1–5)</th><th>Review Text</th><th>Proof Attached</th><th>Verified Badge</th><th>AI Flag</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td><div class="cav"><div class="av av-r">JW</div><span class="t1" style="margin-left:7px">Jessica W.</span></div></td><td>Lux Glow Studio</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">4.8</span></td><td style="color:var(--t3);font-size:12px;max-width:140px">Loved the experience…</td><td><span class="bx bx-ok">📎 Yes</span></td><td><span class="bx bx-ok">✓ Verified</span></td><td><span class="bx bx-ok">Clean</span></td><td><span class="bx bx-ok">Approved</span></td></tr>
            <tr><td><div class="cav"><div class="av av-b">AM</div><span class="t1" style="margin-left:7px">Aisha M.</span></div></td><td>Hair Atelier</td><td><span class="stars" style="color:#d4b0bc">★★☆☆☆</span> <span style="font-size:11.5px;color:var(--t3);font-weight:600">2.1</span></td><td style="color:var(--t3);font-size:12px;max-width:140px">Terrible, stylist was rude…</td><td><span class="bx bx-pn">— No</span></td><td><span class="bx bx-pn">— None</span></td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Abusive</span></td><td><span class="bx bx-fl">Flagged</span></td></tr>
            <tr><td><div class="cav"><div class="av av-g">PK</div><span class="t1" style="margin-left:7px">Priya K.</span></div></td><td>Bloom & Veil</td><td><span class="stars">★★★★★</span> <span style="font-size:11.5px;color:var(--gold);font-weight:600">5.0</span></td><td style="color:var(--t3);font-size:12px;max-width:140px">Perfect bridal glam…</td><td><span class="bx bx-ok">📎 Yes</span></td><td><span class="bx bx-ok">✓ Verified</span></td><td><span class="bx bx-ok">Clean</span></td><td><span class="bx bx-pn">Pending</span></td></tr>
            <tr><td><div class="cav"><div class="av av-s">LB</div><span class="t1" style="margin-left:7px">Lauren B.</span></div></td><td>Serenity Spa</td><td><span class="stars" style="color:#d4b0bc">★☆☆☆☆</span> <span style="font-size:11.5px;color:var(--t3);font-weight:600">1.0</span></td><td style="color:var(--t3);font-size:12px;max-width:140px">Buy our product!…</td><td><span class="bx bx-rj">— No</span></td><td><span class="bx bx-rj">— None</span></td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Spam</span></td><td><span class="bx bx-rj">Rejected</span></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- AI MODERATION -->
    <div id="pg-ai-moderation" style="display:none">
      <div class="ph"><div><div class="ph-h">AI <span>Moderation</span></div><div class="ph-s">Third-party AI APIs — profanity & abuse detection, spam flagging, auto-flagging for admin review. (US-06)</div></div><button class="btn-p" style="background:linear-gradient(135deg,var(--blush),var(--rose))"><i class="fas fa-robot"></i> Run AI Scan</button></div>
      <div class="sg">
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-exclamation-triangle"></i></div><div class="tr d"><i class="fas fa-arrow-down"></i> 8%</div></div><div class="sc-val">5</div><div class="sc-lbl">Flagged Today</div></div>
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-ban"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 2%</div></div><div class="sc-val">23</div><div class="sc-lbl">Spam Detected</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-check-double"></i></div><div class="tr u"><i class="fas fa-arrow-up"></i> 15%</div></div><div class="sc-val">98.2%</div><div class="sc-lbl">Auto-Approve Rate</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-shield-alt"></i></div></div><div class="sc-val">99.1%</div><div class="sc-lbl">AI Accuracy</div></div>
      </div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">Flagged Content Queue</div><span style="font-size:11.5px;background:var(--bx2);color:var(--blush);padding:3px 10px;border-radius:20px;font-weight:600;border:1px solid #ecc0d4">5 items pending</span></div>
        <div class="tw"><table>
          <thead><tr><th>Content Type</th><th>User</th><th>Content Preview</th><th>AI Reason</th><th>Confidence</th><th>Actions</th></tr></thead>
          <tbody>
            <tr><td><span class="cp">⭐ Review</span></td><td class="t1">@aisha_m</td><td style="color:var(--t3);font-size:12px;max-width:190px">"Terrible service, stylist was rude…"</td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Abusive Language</span></td><td><div style="display:flex;align-items:center;gap:7px"><div style="flex:1;height:5px;background:var(--bg);border-radius:4px;overflow:hidden;border:1px solid var(--br)"><div style="width:87%;height:100%;background:var(--blush)"></div></div><span style="font-size:11px;color:var(--blush);font-weight:600">87%</span></div></td><td><button class="bta">Keep</button><button class="btr">Remove</button></td></tr>
            <tr><td><span class="cp">⭐ Review</span></td><td class="t1">@user_849</td><td style="color:var(--t3);font-size:12px;max-width:190px">"Visit our website! www.fake-shop…"</td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Spam / URL</span></td><td><div style="display:flex;align-items:center;gap:7px"><div style="flex:1;height:5px;background:var(--bg);border-radius:4px;overflow:hidden;border:1px solid var(--br)"><div style="width:96%;height:100%;background:var(--rose)"></div></div><span style="font-size:11px;color:var(--rose);font-weight:600">96%</span></div></td><td><button class="bta">Keep</button><button class="btr">Remove</button></td></tr>
            <tr><td><span class="cp">🏪 Listing</span></td><td class="t1">@provider_210</td><td style="color:var(--t3);font-size:12px;max-width:190px">"All services £5! Click here…"</td><td><span class="aif"><i class="fas fa-robot" style="font-size:8.5px"></i> Misleading</span></td><td><div style="display:flex;align-items:center;gap:7px"><div style="flex:1;height:5px;background:var(--bg);border-radius:4px;overflow:hidden;border:1px solid var(--br)"><div style="width:72%;height:100%;background:var(--gold)"></div></div><span style="font-size:11px;color:var(--gold);font-weight:600">72%</span></div></td><td><button class="bta">Keep</button><button class="btr">Remove</button></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- CLIENTS -->
    <div id="pg-clients" style="display:none">
      <div class="ph"><div><div class="ph-h">Clients <span>(End Users)</span></div><div class="ph-s">Consumers who browse the directory, search by location, and submit reviews. Role: Client.</div></div><button class="btn-p"><i class="fas fa-download"></i> Export</button></div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">All Registered Clients</div></div>
        <div class="tw"><table>
          <thead><tr><th>User</th><th>Email</th><th>Location</th><th>Joined</th><th>Reviews Submitted</th><th>GDPR Consent</th><th>Status</th></tr></thead>
          <tbody>
            <tr><td><div class="cav"><div class="av av-r">JW</div><span class="t1" style="margin-left:7px">Jessica Wilson</span></div></td><td style="color:var(--t3);font-size:12px">j.wilson@email.co.uk</td><td>Shoreditch, E1</td><td style="color:var(--t3);font-size:12px">12 Jan 2024</td><td>14 reviews</td><td><span class="bx bx-ok">Consented</span></td><td><span class="bx bx-ok">Active</span></td></tr>
            <tr><td><div class="cav"><div class="av av-b">AM</div><span class="t1" style="margin-left:7px">Aisha Malik</span></div></td><td style="color:var(--t3);font-size:12px">a.malik@email.co.uk</td><td>Brixton, SW9</td><td style="color:var(--t3);font-size:12px">3 Mar 2024</td><td>7 reviews</td><td><span class="bx bx-ok">Consented</span></td><td><span class="bx bx-fl">Flagged</span></td></tr>
            <tr><td><div class="cav"><div class="av av-g">PK</div><span class="t1" style="margin-left:7px">Priya Kumar</span></div></td><td style="color:var(--t3);font-size:12px">p.kumar@email.co.uk</td><td>Wembley, HA9</td><td style="color:var(--t3);font-size:12px">18 Feb 2024</td><td>22 reviews</td><td><span class="bx bx-ok">Consented</span></td><td><span class="bx bx-ok">Active</span></td></tr>
            <tr><td><div class="cav"><div class="av av-s">LB</div><span class="t1" style="margin-left:7px">Lauren Brooks</span></div></td><td style="color:var(--t3);font-size:12px">l.brooks@email.co.uk</td><td>Clapham, SW4</td><td style="color:var(--t3);font-size:12px">5 Apr 2024</td><td>3 reviews</td><td><span class="bx bx-pn">Pending</span></td><td><span class="bx bx-pn">Pending</span></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- PROVIDERS -->
    <div id="pg-providers" style="display:none">
      <div class="ph"><div><div class="ph-h">Service <span>Providers</span></div><div class="ph-s">Salons, freelancers, and beauty professionals. Role: Provider. (US-02, US-07)</div></div><button class="btn-p"><i class="fas fa-download"></i> Export</button></div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">All Service Providers</div></div>
        <div class="tw"><table>
          <thead><tr><th>Business</th><th>Owner</th><th>Category</th><th>Location</th><th>Profile Status</th><th>Reviews</th><th>Review Replies</th><th>Actions</th></tr></thead>
          <tbody>
            <tr><td class="t1">Bloom & Veil Bridal</td><td>Chloe Rivers</td><td><span class="cp">💄 Makeup</span></td><td>Mayfair, W1</td><td><span class="bx bx-ok">Approved</span></td><td>312</td><td><span class="bx bx-ok">Enabled</span></td><td><button class="bta">View</button><button class="btr">Suspend</button></td></tr>
            <tr><td class="t1">Lux Glow Studio</td><td>Amira Hassan</td><td><span class="cp">💅 Nails</span></td><td>Shoreditch, E1</td><td><span class="bx bx-ok">Approved</span></td><td>287</td><td><span class="bx bx-ok">Enabled</span></td><td><button class="bta">View</button><button class="btr">Suspend</button></td></tr>
            <tr><td class="t1">The Hair Atelier</td><td>Niamh O'Connor</td><td><span class="cp">✂️ Hair</span></td><td>Camden, NW1</td><td><span class="bx bx-pn">Pending</span></td><td>—</td><td><span class="bx bx-pn">Pending</span></td><td><button class="bta">Approve</button><button class="btr">Reject</button></td></tr>
            <tr><td class="t1">Serenity Spa & Brows</td><td>Fatima Malik</td><td><span class="cp">🌿 Wellness</span></td><td>Kensington, W8</td><td><span class="bx bx-pn">Pending</span></td><td>—</td><td><span class="bx bx-pn">Pending</span></td><td><button class="bta">Approve</button><button class="btr">Reject</button></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- AUTHENTICATION -->
    <div id="pg-authentication" style="display:none">
      <div class="ph"><div><div class="ph-h">Authentication <span>& Role Selection</span></div><div class="ph-s">Login, registration, and role selection (Client / Provider / Admin). Role-based access control.</div></div></div>
      <div class="sg">
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-users"></i></div></div><div class="sc-val">1,558</div><div class="sc-lbl">Clients Registered</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-cut"></i></div></div><div class="sc-val">284</div><div class="sc-lbl">Providers Registered</div></div>
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-user-shield"></i></div></div><div class="sc-val">3</div><div class="sc-lbl">Admin Accounts</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-sign-in-alt"></i></div></div><div class="sc-val">840</div><div class="sc-lbl">Logins Today</div></div>
      </div>
      <div class="pn">
        <div class="pn-h"><div class="pn-t">Role-Based Access Matrix</div></div>
        <div class="tw"><table>
          <thead><tr><th>Permission</th><th>Client (End User)</th><th>Service Provider</th><th>Administrator</th></tr></thead>
          <tbody>
            <tr><td class="t1">Register / Login</td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
            <tr><td class="t1">Browse Directory & Search</td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
            <tr><td class="t1">Submit Reviews</td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-rj">✗ No</span></td></tr>
            <tr><td class="t1">Create Business Profile</td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-ok">✓ Yes</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
            <tr><td class="t1">Approve / Reject Listings</td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
            <tr><td class="t1">Moderate Reviews</td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
            <tr><td class="t1">Respond to Reviews</td><td><span class="bx bx-rj">✗ No</span></td><td><span class="bx bx-ok">✓ Yes (plan-based)</span></td><td><span class="bx bx-ok">✓ Yes</span></td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- GDPR -->
    <div id="pg-gdpr" style="display:none">
      <div class="ph"><div><div class="ph-h">GDPR <span>& Data Protection</span></div><div class="ph-s">UK GDPR compliance — explicit consent, right to access & deletion, encrypted storage, role-based access.</div></div></div>
      <div class="sg">
        <div class="sc r"><div class="sc-h"><div class="sc-ico r"><i class="fas fa-file-alt"></i></div></div><div class="sc-val">12</div><div class="sc-lbl">Data Access Requests</div></div>
        <div class="sc g"><div class="sc-h"><div class="sc-ico g"><i class="fas fa-trash-alt"></i></div></div><div class="sc-val">4</div><div class="sc-lbl">Deletion Requests</div></div>
        <div class="sc b"><div class="sc-h"><div class="sc-ico b"><i class="fas fa-check-circle"></i></div></div><div class="sc-val">98.6%</div><div class="sc-lbl">Consent Rate</div></div>
        <div class="sc s"><div class="sc-h"><div class="sc-ico s"><i class="fas fa-lock"></i></div></div><div class="sc-val">100%</div><div class="sc-lbl">Encryption Coverage</div></div>
      </div>
      <div class="geq">
        <div class="pn">
          <div class="pn-h"><div class="pn-t">Pending Data Requests</div><span class="pn-a">Process All</span></div>
          <div class="tw"><table><thead><tr><th>User</th><th>Request Type</th><th>Submitted</th><th>Deadline</th><th>Action</th></tr></thead><tbody>
            <tr><td class="t1">Jessica Wilson</td><td><span class="bx bx-pn">Data Access</span></td><td style="color:var(--t3);font-size:12px">01 Jul 2024</td><td style="color:var(--rose);font-size:12px;font-weight:500">30 Jul 2024</td><td><button class="bta">Process</button></td></tr>
            <tr><td class="t1">User #1028</td><td><span class="bx bx-rj">Deletion</span></td><td style="color:var(--t3);font-size:12px">28 Jun 2024</td><td style="color:var(--sage);font-size:12px;font-weight:500">Done</td><td><span class="bx bx-ok">Fulfilled</span></td></tr>
            <tr><td class="t1">Lauren Brooks</td><td><span class="bx bx-pn">Data Access</span></td><td style="color:var(--t3);font-size:12px">03 Jul 2024</td><td style="color:var(--gold);font-size:12px;font-weight:500">01 Aug 2024</td><td><button class="bta">Process</button></td></tr>
          </tbody></table></div>
        </div>
        <div class="pn">
          <div class="pn-h"><div class="pn-t">UK GDPR Compliance Checklist</div></div>
          <div style="padding:14px 18px">
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Explicit consent at signup</div><div class="gc-sub">Checkbox + timestamp · UK GDPR Art. 7</div></div></div>
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Privacy Policy & Terms displayed</div><div class="gc-sub">Linked at registration screen</div></div></div>
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Data minimisation applied</div><div class="gc-sub">Only required fields collected</div></div></div>
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Encrypted storage & communication</div><div class="gc-sub">AES-256 at rest · TLS in transit</div></div></div>
            <div class="gc wn"><i class="fas fa-clock" style="color:var(--gold);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Annual GDPR audit</div><div class="gc-sub">Due: September 2024</div></div></div>
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Right to access & erasure</div><div class="gc-sub">Automated within 30 days</div></div></div>
            <div class="gc ok"><i class="fas fa-check-circle" style="color:var(--sage);font-size:15px;flex-shrink:0"></i><div><div class="gc-lbl">Role-based access to sensitive data</div><div class="gc-sub">Admin-only restricted routes</div></div></div>
          </div>
        </div>
      </div>
    </div>

  </div>
</main>

<script>
const PM={dashboard:{title:'Dashboard',crumb:'Overview'},'directory':{title:'Directory',crumb:'Directory'},'business-profiles':{title:'Business Profiles',crumb:'Directory'},'review-system':{title:'Review System',crumb:'Reviews'},'ai-moderation':{title:'AI Moderation',crumb:'Reviews'},clients:{title:'Clients',crumb:'Users'},providers:{title:'Service Providers',crumb:'Users'},authentication:{title:'Authentication & Roles',crumb:'Users'},gdpr:{title:'GDPR & Data Protection',crumb:'Compliance'}};
function sp(k){document.querySelectorAll('[id^="pg-"]').forEach(e=>e.style.display='none');const pg=document.getElementById('pg-'+k);if(pg)pg.style.display='block';const i=PM[k]||{title:k,crumb:k};document.getElementById('tb-title').textContent=i.title;document.getElementById('tb-crumb').textContent=i.crumb;document.querySelectorAll('.sb-item').forEach(e=>e.classList.toggle('on',(e.getAttribute('onclick')||'').includes("'"+k+"'")));document.querySelector('.ct').scrollTo(0,0);document.getElementById('sb').classList.remove('open');}
document.querySelectorAll('.tab').forEach(t=>{t.addEventListener('click',function(){this.closest('.tabs').querySelectorAll('.tab').forEach(s=>s.classList.remove('on'));this.classList.add('on');});});
document.querySelectorAll('.bta,.btr').forEach(b=>{b.addEventListener('click',e=>{e.stopPropagation();const row=b.closest('tr');if(!row)return;row.style.transition='background .3s';row.style.background=b.classList.contains('bta')?'rgba(78,144,112,0.07)':'rgba(200,85,110,0.05)';setTimeout(()=>{row.style.background='';},800);});});
</script>
</body>
</html>