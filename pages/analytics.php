<?php
include '../includes/auth.php'; include '../includes/db.php'; include '../includes/analyzer.php';
$uid=$_SESSION['user_id']; $uname=$_SESSION['user_name'];

$hist=mysqli_query($conn,"SELECT rh.score,rh.submitted_at,r.input_type FROM resume_history rh JOIN resumes r ON rh.resume_id=r.id WHERE rh.user_id='$uid' ORDER BY rh.submitted_at ASC");
$hist_rows=[];
while($r=mysqli_fetch_assoc($hist)) $hist_rows[]=$r;

$mist_sec=mysqli_query($conn,"SELECT section,COUNT(*) as cnt FROM mistake_roster WHERE user_id='$uid' GROUP BY section ORDER BY cnt DESC");
$sec_rows=[];
while($s=mysqli_fetch_assoc($mist_sec)) $sec_rows[]=$s;

$mist_all=mysqli_query($conn,"SELECT m.*,r.submitted_at as rd FROM mistake_roster m JOIN resumes r ON m.resume_id=r.id WHERE m.user_id='$uid' ORDER BY FIELD(m.severity,'high','medium','low'),m.recorded_at DESC");
$mist_rows=[];
while($s=mysqli_fetch_assoc($mist_all)) $mist_rows[]=$s;

$skill_q=mysqli_query($conn,"SELECT skill_name,MAX(skill_score) as skill_score,COUNT(*) as cnt FROM skills WHERE resume_id IN(SELECT id FROM resumes WHERE user_id='$uid') GROUP BY skill_name ORDER BY cnt DESC,skill_score DESC LIMIT 12");
$skill_rows=[];
while($s=mysqli_fetch_assoc($skill_q)) $skill_rows[]=$s;

$total=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM resumes WHERE user_id='$uid'"))['t'];
$best=mysqli_fetch_assoc(mysqli_query($conn,"SELECT MAX(score) as t FROM resumes WHERE user_id='$uid'"))['t']??0;
$avg=round(mysqli_fetch_assoc(mysqli_query($conn,"SELECT AVG(score) as t FROM resumes WHERE user_id='$uid'"))['t']??0);
$mt=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE user_id='$uid'"))['t'];
$mh=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE user_id='$uid' AND severity='high'"))['t'];
$mm=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE user_id='$uid' AND severity='medium'"))['t'];
$ml=mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE user_id='$uid' AND severity='low'"))['t'];

$p_scores=[]; $p_dates=[];
foreach($hist_rows as $r){$p_scores[]=(int)$r['score'];$p_dates[]=date('d M Y',strtotime($r['submitted_at']));}
$p_slabels=[]; $p_scounts=[];
foreach($sec_rows as $s){$p_slabels[]=$s['section'];$p_scounts[]=(int)$s['cnt'];}
$p_klabels=[]; $p_kcounts=[];
foreach($skill_rows as $s){$p_klabels[]=$s['skill_name'];$p_kcounts[]=(int)$s['cnt'];}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Analytics Dashboard - IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<!-- Apache ECharts -->
<script src="https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js"></script>
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<style>
/* ===== TABLEAU-STYLE DASHBOARD ===== */
.dash-header{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 60%,#0f3460 100%);border-bottom:1px solid rgba(255,255,255,0.06);padding:30px 0 22px;position:relative;overflow:hidden;}
.dash-header::before{content:'';position:absolute;width:500px;height:500px;background:radial-gradient(circle,rgba(99,102,241,0.12) 0%,transparent 70%);top:-150px;right:-50px;border-radius:50%;}

/* Tableau-style toolbar */
.tableau-toolbar{background:#1e2433;border:1px solid rgba(255,255,255,0.08);border-radius:12px;padding:10px 18px;margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;}
.toolbar-left{display:flex;align-items:center;gap:16px;}
.toolbar-badge{display:flex;align-items:center;gap:6px;font-size:0.78rem;color:var(--text-muted);}
.toolbar-badge strong{color:#fff;}
.live-dot{width:8px;height:8px;border-radius:50%;background:#10b981;animation:pulse-dot 2s infinite;}
@keyframes pulse-dot{0%,100%{opacity:1;transform:scale(1)}50%{opacity:0.5;transform:scale(1.3)}}

/* KPI Cards */
.kpi{background:#1e2433;border:1px solid rgba(255,255,255,0.07);border-radius:14px;padding:20px;border-left:4px solid;transition:all 0.25s;position:relative;overflow:hidden;}
.kpi::after{content:'';position:absolute;top:0;right:0;width:60px;height:100%;opacity:0.05;}
.kpi:hover{transform:translateY(-3px);box-shadow:0 8px 30px rgba(0,0,0,0.4);}
.kpi-num{font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:800;line-height:1;}
.kpi-change{font-size:0.72rem;margin-top:6px;}

/* Tableau-style tabs */
.tab-strip{display:flex;background:#1a1f2e;border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:5px;gap:4px;margin-bottom:22px;flex-wrap:wrap;}
.tab-btn{background:none;border:none;color:var(--text-muted);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.82rem;font-weight:600;padding:9px 16px;border-radius:9px;cursor:pointer;transition:all 0.2s;display:flex;align-items:center;gap:7px;white-space:nowrap;}
.tab-btn:hover{color:#fff;background:rgba(255,255,255,0.06);}
.tab-btn.active{background:linear-gradient(135deg,var(--primary),var(--primary-dark));color:#fff;box-shadow:0 4px 15px rgba(99,102,241,0.4);}
.tab-pane{display:none;animation:fadeUp 0.3s ease;}
.tab-pane.active{display:block;}

/* Tableau chart card */
.chart-card{background:#1e2433;border:1px solid rgba(255,255,255,0.07);border-radius:14px;overflow:hidden;margin-bottom:22px;}
.chart-card-header{padding:16px 20px 0;display:flex;justify-content:space-between;align-items:flex-start;}
.chart-card-title{font-family:'Space Grotesk',sans-serif;font-size:0.9rem;font-weight:700;color:#fff;display:flex;align-items:center;gap:8px;}
.chart-card-sub{font-size:0.73rem;color:var(--text-muted);margin-top:3px;}
.chart-card-body{padding:12px 16px 16px;}
.chart-tag{background:rgba(99,102,241,0.15);color:#a5b4fc;padding:3px 10px;border-radius:6px;font-size:0.7rem;font-weight:600;border:1px solid rgba(99,102,241,0.2);}

/* Summary strip */
.summary-strip{background:#1a1f2e;border:1px solid rgba(255,255,255,0.07);border-radius:12px;padding:12px 20px;margin-bottom:20px;display:flex;align-items:center;gap:24px;flex-wrap:wrap;}
.ss-item{display:flex;align-items:center;gap:8px;font-size:0.83rem;}
.ss-dot{width:9px;height:9px;border-radius:50%;flex-shrink:0;}

/* DataTables dark theme */
.dataTables_wrapper{color:var(--text);}
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_info{color:var(--text-muted);font-size:0.8rem;}
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input{background:#252d3d!important;border:1px solid rgba(255,255,255,0.1)!important;border-radius:8px!important;color:#fff!important;padding:6px 12px!important;font-size:0.82rem;}
.dataTables_wrapper .dataTables_filter input:focus{border-color:var(--primary)!important;outline:none;}
.dataTables_wrapper .dataTables_paginate .paginate_button{background:#252d3d!important;border:1px solid rgba(255,255,255,0.08)!important;color:var(--text-muted)!important;border-radius:8px!important;margin:0 2px;font-size:0.8rem;padding:5px 12px!important;}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover{background:rgba(99,102,241,0.3)!important;color:#fff!important;border-color:var(--primary)!important;}
.dataTables_wrapper .dataTables_paginate .paginate_button.current{background:linear-gradient(135deg,var(--primary),var(--primary-dark))!important;color:#fff!important;border-color:var(--primary)!important;}
table.dataTable thead th{background:#252d3d!important;color:#a5b4fc!important;font-family:'Space Grotesk',sans-serif;font-size:0.77rem;text-transform:uppercase;letter-spacing:0.7px;border-bottom:2px solid rgba(99,102,241,0.3)!important;padding:13px 16px!important;}
table.dataTable tbody tr{background:transparent!important;}
table.dataTable tbody tr:hover td{background:rgba(99,102,241,0.06)!important;}
table.dataTable tbody td{border-color:rgba(255,255,255,0.04)!important;padding:12px 16px!important;vertical-align:middle;color:var(--text);font-size:0.87rem;}
table.dataTable.no-footer{border-bottom:1px solid rgba(255,255,255,0.05)!important;}

/* Score bar */
.sbar-wrap{background:rgba(255,255,255,0.07);border-radius:5px;height:7px;overflow:hidden;min-width:80px;}
.sbar-fill{height:100%;border-radius:5px;transition:width 0.6s ease;}

/* Chips */
.chip{padding:3px 10px;border-radius:20px;font-size:0.74rem;font-weight:600;display:inline-block;}

@keyframes fadeUp{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" style="color:white;"><i class="fas fa-bars"></i></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
        <li><a class="nav-link" href="resume_form.php"><i class="fas fa-search me-1"></i>Analyze</a></li>
        <li><a class="nav-link" href="upload_resume.php"><i class="fas fa-upload me-1"></i>Upload</a></li>
        <li><a class="nav-link" href="create_resume.php"><i class="fas fa-file-alt me-1"></i>Create</a></li>
        <li><a class="nav-link" href="resume_tips.php"><i class="fas fa-lightbulb me-1"></i>Tips</a></li>
        <li><a class="nav-link" href="mistake_roster.php"><i class="fas fa-exclamation-triangle me-1"></i>Mistakes</a></li>
        <li><a class="nav-link active" href="analytics.php"><i class="fas fa-chart-bar me-1"></i>Analytics</a></li>
        <li><a class="nav-link" href="../logout.php" style="color:#f87171!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Dashboard Header -->
<div class="dash-header">
  <div class="container position-relative" style="z-index:1;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px;">
          <div class="live-dot"></div>
          <span style="font-size:0.76rem;color:var(--text-muted);font-weight:600;">LIVE DATA — intelliresume_db @ localhost</span>
        </div>
        <h4 style="font-family:'Space Grotesk',sans-serif;color:#fff;font-weight:800;margin-bottom:4px;font-size:1.6rem;">
          <i class="fas fa-chart-bar me-2" style="color:var(--primary);"></i>Analytics Dashboard
        </h4>
        <p style="color:var(--text-muted);margin:0;font-size:0.86rem;">
          Welcome, <strong style="color:#a5b4fc;"><?=htmlspecialchars($uname)?></strong> &nbsp;·&nbsp; Powered by <strong style="color:var(--primary);">Apache ECharts</strong> + <strong style="color:#0ea5e9;">DataTables</strong>
        </p>
      </div>
      <div class="d-flex gap-2">
        <a href="resume_form.php" class="btn btn-primary btn-sm px-3"><i class="fas fa-plus me-1"></i>New Analysis</a>
        <a href="mistake_roster.php" class="btn btn-sm btn-outline-light"><i class="fas fa-list me-1"></i>All Mistakes</a>
      </div>
    </div>
  </div>
</div>

<div class="container py-4">

<!-- Toolbar -->
<div class="tableau-toolbar">
  <div class="toolbar-left">
    <div class="toolbar-badge"><i class="fas fa-database" style="color:var(--primary);"></i> Source: <strong>intelliresume_db</strong></div>
    <div class="toolbar-badge"><i class="fas fa-clock" style="color:#f59e0b;"></i> Updated: <strong><?=date('d M Y, h:i A')?></strong></div>
    <div class="toolbar-badge"><i class="fas fa-user" style="color:#10b981;"></i> User: <strong><?=htmlspecialchars($uname)?></strong></div>
  </div>
  <div class="d-flex gap-2">
    <span style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#a5b4fc;padding:4px 12px;border-radius:8px;font-size:0.75rem;font-weight:600;">Apache ECharts</span>
    <span style="background:rgba(14,165,233,0.15);border:1px solid rgba(14,165,233,0.3);color:#7dd3fc;padding:4px 12px;border-radius:8px;font-size:0.75rem;font-weight:600;">DataTables</span>
  </div>
</div>

<!-- KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-3">
    <div class="kpi" style="border-left-color:var(--primary);">
      <div class="d-flex justify-content-between mb-2">
        <div><div class="kpi-num" style="color:var(--primary);"><?=$total?></div><div style="font-size:0.78rem;color:var(--text-muted);">Total Resumes</div></div>
        <div style="width:40px;height:40px;background:rgba(99,102,241,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-file-alt" style="color:var(--primary);"></i></div>
      </div>
      <div class="kpi-change" style="color:var(--text-muted);">Manual + Uploaded</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="kpi" style="border-left-color:#10b981;">
      <div class="d-flex justify-content-between mb-2">
        <div><div class="kpi-num" style="color:#10b981;"><?=$best?><small style="font-size:1rem;opacity:0.6;">/100</small></div><div style="font-size:0.78rem;color:var(--text-muted);">Best Score</div></div>
        <div style="width:40px;height:40px;background:rgba(16,185,129,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-trophy" style="color:#10b981;"></i></div>
      </div>
      <div class="kpi-change" style="color:var(--text-muted);">Highest achieved</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="kpi" style="border-left-color:#f59e0b;">
      <div class="d-flex justify-content-between mb-2">
        <div><div class="kpi-num" style="color:#f59e0b;"><?=$avg?><small style="font-size:1rem;opacity:0.6;">/100</small></div><div style="font-size:0.78rem;color:var(--text-muted);">Average Score</div></div>
        <div style="width:40px;height:40px;background:rgba(245,158,11,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-star" style="color:#f59e0b;"></i></div>
      </div>
      <div class="kpi-change" style="color:var(--text-muted);">Across all submissions</div>
    </div>
  </div>
  <div class="col-6 col-md-3">
    <div class="kpi" style="border-left-color:#ef4444;">
      <div class="d-flex justify-content-between mb-2">
        <div><div class="kpi-num" style="color:#ef4444;"><?=$mt?></div><div style="font-size:0.78rem;color:var(--text-muted);">Total Mistakes</div></div>
        <div style="width:40px;height:40px;background:rgba(239,68,68,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-exclamation-triangle" style="color:#ef4444;"></i></div>
      </div>
      <div class="kpi-change"><span style="color:#ef4444;"><?=$mh?> high</span> &nbsp;·&nbsp; <span style="color:#f59e0b;"><?=$mm?> med</span> &nbsp;·&nbsp; <span style="color:#10b981;"><?=$ml?> low</span></div>
    </div>
  </div>
</div>

<!-- Tab Strip -->
<div class="tab-strip">
  <button class="tab-btn active" onclick="showTab('charts',this)"><i class="fas fa-chart-line"></i>ECharts Overview</button>
  <button class="tab-btn" onclick="showTab('scores',this)"><i class="fas fa-table"></i>Score History</button>
  <button class="tab-btn" onclick="showTab('mistakes',this)"><i class="fas fa-exclamation-triangle"></i>Mistake Analysis</button>
  <button class="tab-btn" onclick="showTab('skills',this)"><i class="fas fa-tools"></i>Skills Table</button>
  <button class="tab-btn" onclick="showTab('sections',this)"><i class="fas fa-layer-group"></i>Section Breakdown</button>
</div>

<!-- TAB 1: ECharts Overview -->
<div class="tab-pane active" id="tab-charts">
  <div class="row g-4">
    <!-- Score Trend -->
    <div class="col-md-8">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-chart-area" style="color:var(--primary);"></i>ATS Score Trend</div>
            <div class="chart-card-sub">Resume score improvement over time — interactive zoom enabled</div>
          </div>
          <span class="chart-tag">Line Chart</span>
        </div>
        <div class="chart-card-body"><div id="scoreTrend" style="height:280px;"></div></div>
      </div>
    </div>
    <!-- Severity Donut -->
    <div class="col-md-4">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-chart-pie" style="color:#ef4444;"></i>Severity Split</div>
            <div class="chart-card-sub">Mistake distribution by severity</div>
          </div>
          <span class="chart-tag">Donut</span>
        </div>
        <div class="chart-card-body"><div id="sevDonut" style="height:280px;"></div></div>
      </div>
    </div>
    <!-- Section Bar -->
    <div class="col-md-6">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-chart-bar" style="color:#f59e0b;"></i>Mistakes by Section</div>
            <div class="chart-card-sub">Which resume sections need most improvement</div>
          </div>
          <span class="chart-tag">Bar Chart</span>
        </div>
        <div class="chart-card-body"><div id="secBar" style="height:270px;"></div></div>
      </div>
    </div>
    <!-- Skills Horizontal Bar -->
    <div class="col-md-6">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-tools" style="color:#10b981;"></i>Top Skills Detected</div>
            <div class="chart-card-sub">Most frequently listed skills across all resumes</div>
          </div>
          <span class="chart-tag">Horizontal Bar</span>
        </div>
        <div class="chart-card-body"><div id="skillBar" style="height:270px;"></div></div>
      </div>
    </div>
    <!-- Gauge -->
    <div class="col-md-4">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-tachometer-alt" style="color:var(--accent);"></i>Performance Gauge</div>
            <div class="chart-card-sub">Overall average ATS score meter</div>
          </div>
          <span class="chart-tag">Gauge</span>
        </div>
        <div class="chart-card-body"><div id="gauge" style="height:240px;"></div></div>
      </div>
    </div>
    <!-- Radar -->
    <div class="col-md-4">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-spider" style="color:#0ea5e9;"></i>Section Radar</div>
            <div class="chart-card-sub">Mistakes across all resume sections</div>
          </div>
          <span class="chart-tag">Radar</span>
        </div>
        <div class="chart-card-body"><div id="radar" style="height:240px;"></div></div>
      </div>
    </div>
    <!-- Stacked Bar severity -->
    <div class="col-md-4">
      <div class="chart-card">
        <div class="chart-card-header">
          <div>
            <div class="chart-card-title"><i class="fas fa-layer-group" style="color:#14b8a6;"></i>Section Potential</div>
            <div class="chart-card-sub">Max ATS points per section</div>
          </div>
          <span class="chart-tag">Bar Chart</span>
        </div>
        <div class="chart-card-body"><div id="potBar" style="height:240px;"></div></div>
      </div>
    </div>
  </div>
</div>

<!-- TAB 2: Score History -->
<div class="tab-pane" id="tab-scores">
  <div class="summary-strip">
    <div class="ss-item"><div class="ss-dot" style="background:#10b981;"></div><span style="color:var(--text-muted);">Best:</span><strong style="color:#10b981;"><?=$best?>/100</strong></div>
    <div class="ss-item"><div class="ss-dot" style="background:#f59e0b;"></div><span style="color:var(--text-muted);">Average:</span><strong style="color:#f59e0b;"><?=$avg?>/100</strong></div>
    <div class="ss-item"><div class="ss-dot" style="background:var(--primary);"></div><span style="color:var(--text-muted);">Total:</span><strong style="color:var(--primary);"><?=$total?> resumes</strong></div>
  </div>
  <div class="chart-card">
    <div class="chart-card-header">
      <div><div class="chart-card-title"><i class="fas fa-table" style="color:var(--primary);"></i>Resume Score History</div>
      <div class="chart-card-sub">Sortable & searchable — click column headers to sort</div></div>
    </div>
    <div class="chart-card-body">
      <div class="table-responsive">
        <table id="tbl-scores" class="table table-hover w-100">
          <thead><tr><th>#</th><th>Date & Time</th><th>Type</th><th>Score</th><th>Bar</th><th>Grade</th></tr></thead>
          <tbody>
          <?php $i=1; foreach(array_reverse($hist_rows) as $r):
            $s=(int)$r['score'];
            $bc=$s>=70?'#10b981':($s>=40?'#f59e0b':'#ef4444');
            $grade=$s>=90?'A+':($s>=80?'A':($s>=70?'B+':($s>=60?'B':($s>=40?'C':'D'))));
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td><?=date('d M Y, h:i A',strtotime($r['submitted_at']))?></td>
            <td><span class="chip" style="background:rgba(99,102,241,0.2);border:1px solid rgba(99,102,241,0.3);color:#a5b4fc;"><?=ucfirst($r['input_type'])?></span></td>
            <td><strong style="color:<?=$bc?>;font-size:1.05rem;"><?=$s?>/100</strong></td>
            <td style="min-width:100px;"><div class="sbar-wrap"><div class="sbar-fill" style="width:<?=$s?>%;background:<?=$bc?>;"></div></div></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=$grade?></span></td>
          </tr>
          <?php endforeach; if(empty($hist_rows)): ?>
          <tr><td colspan="6" class="text-center py-4" style="color:var(--text-muted);">No scores yet. <a href="resume_form.php" style="color:var(--primary);">Analyze a resume!</a></td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- TAB 3: Mistakes -->
<div class="tab-pane" id="tab-mistakes">
  <div class="summary-strip">
    <div class="ss-item"><div class="ss-dot" style="background:#ef4444;"></div><span style="color:var(--text-muted);">High:</span><strong style="color:#ef4444;"><?=$mh?></strong></div>
    <div class="ss-item"><div class="ss-dot" style="background:#f59e0b;"></div><span style="color:var(--text-muted);">Medium:</span><strong style="color:#f59e0b;"><?=$mm?></strong></div>
    <div class="ss-item"><div class="ss-dot" style="background:#10b981;"></div><span style="color:var(--text-muted);">Low:</span><strong style="color:#10b981;"><?=$ml?></strong></div>
    <div class="ss-item"><div class="ss-dot" style="background:var(--primary);"></div><span style="color:var(--text-muted);">Total:</span><strong style="color:var(--primary);"><?=$mt?></strong></div>
  </div>
  <div class="chart-card">
    <div class="chart-card-header">
      <div><div class="chart-card-title"><i class="fas fa-exclamation-triangle" style="color:#ef4444;"></i>All Detected Mistakes</div>
      <div class="chart-card-sub">Filter by severity — fix high priority mistakes first for best ATS score</div></div>
    </div>
    <div class="chart-card-body">
      <div class="table-responsive">
        <table id="tbl-mistakes" class="table table-hover w-100">
          <thead><tr><th>#</th><th>Section</th><th>Mistake Description</th><th>Severity</th><th>Date</th></tr></thead>
          <tbody>
          <?php $i=1; foreach($mist_rows as $m):
            $bc=$m['severity']=='high'?'#ef4444':($m['severity']=='medium'?'#f59e0b':'#10b981');
            $icon=$m['severity']=='high'?'times-circle':($m['severity']=='medium'?'exclamation-circle':'info-circle');
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td><strong style="color:#a5b4fc;"><?=htmlspecialchars($m['section'])?></strong></td>
            <td><i class="fas fa-<?=$icon?> me-2" style="color:<?=$bc?>;"></i><?=htmlspecialchars($m['mistake'])?></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=ucfirst($m['severity'])?></span></td>
            <td style="color:var(--text-muted);font-size:0.82rem;"><?=date('d M Y',strtotime($m['rd']))?></td>
          </tr>
          <?php endforeach; if(empty($mist_rows)): ?>
          <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted);">No mistakes found yet!</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- TAB 4: Skills -->
<div class="tab-pane" id="tab-skills">
  <div class="chart-card">
    <div class="chart-card-header">
      <div><div class="chart-card-title"><i class="fas fa-tools" style="color:#10b981;"></i>Skills Detected Across All Resumes</div>
      <div class="chart-card-sub">Green = high ATS value · Yellow = medium · Blue = standard skill</div></div>
    </div>
    <div class="chart-card-body">
      <div class="table-responsive">
        <table id="tbl-skills" class="table table-hover w-100">
          <thead><tr><th>#</th><th>Skill Name</th><th>ATS Score</th><th>Level</th><th>Times Used</th><th>Score Bar</th><th>ATS Keyword</th></tr></thead>
          <tbody>
          <?php
          $ats_kw=['python','java','php','mysql','html','css','javascript','sql','excel','c++','react','nodejs','bootstrap','git','linux','mongodb','django','aws','machine learning','data analysis','communication','teamwork','leadership','typescript','docker'];
          $i=1; foreach($skill_rows as $s):
            $is_ats=in_array(strtolower($s['skill_name']),$ats_kw);
            $sc=(int)$s['skill_score'];
            $bc=$sc>=20?'#10b981':($sc>=10?'#f59e0b':'var(--primary)');
            $level=$sc>=20?'High ATS':($sc>=10?'Medium':'Standard');
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td><strong style="color:#fff;"><?=htmlspecialchars($s['skill_name'])?></strong></td>
            <td><strong style="color:<?=$bc?>;"><?=$sc?> pts</strong></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=$level?></span></td>
            <td style="color:var(--text);"><?=$s['cnt']?>×</td>
            <td style="min-width:90px;"><div class="sbar-wrap"><div class="sbar-fill" style="width:<?=min(100,$sc*3.3)?>%;background:<?=$bc?>;"></div></div></td>
            <td>
              <?php if($is_ats): ?>
              <span class="chip" style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#34d399;"><i class="fas fa-check me-1"></i>ATS Keyword</span>
              <?php else: ?>
              <span class="chip" style="background:rgba(100,116,139,0.12);border:1px solid rgba(100,116,139,0.25);color:#94a3b8;">Generic</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; if(empty($skill_rows)): ?>
          <tr><td colspan="7" class="text-center py-4" style="color:var(--text-muted);">No skills detected yet.</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- TAB 5: Section Breakdown -->
<div class="tab-pane" id="tab-sections">
  <div class="row g-4">
    <div class="col-md-7">
      <div class="chart-card">
        <div class="chart-card-header">
          <div><div class="chart-card-title"><i class="fas fa-layer-group" style="color:#0ea5e9;"></i>Mistakes Per Section</div>
          <div class="chart-card-sub">Sorted by mistake count — fix high priority sections first</div></div>
        </div>
        <div class="chart-card-body">
          <div class="table-responsive">
            <table id="tbl-sections" class="table table-hover w-100">
              <thead><tr><th>#</th><th>Section</th><th>Mistakes</th><th>Frequency</th><th>Priority</th></tr></thead>
              <tbody>
              <?php $i=1; $max_cnt=!empty($sec_rows)?max(array_column($sec_rows,'cnt')):1;
              foreach($sec_rows as $s):
                $pct=round(($s['cnt']/$max_cnt)*100);
                $pri=$pct>=80?['High','#ef4444']:($pct>=40?['Medium','#f59e0b']:['Low','#10b981']);
              ?>
              <tr>
                <td style="color:var(--text-muted);"><?=$i++?></td>
                <td><strong style="color:#a5b4fc;"><?=htmlspecialchars($s['section'])?></strong></td>
                <td><strong style="color:#fff;font-size:1rem;"><?=$s['cnt']?></strong></td>
                <td style="min-width:100px;"><div class="sbar-wrap"><div class="sbar-fill" style="width:<?=$pct?>%;background:<?=$pri[1]?>;"></div></div></td>
                <td><span class="chip" style="background:<?=$pri[1]?>22;border:1px solid <?=$pri[1]?>55;color:<?=$pri[1]?>;"><?=$pri[0]?> Priority</span></td>
              </tr>
              <?php endforeach; if(empty($sec_rows)): ?>
              <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted);">No section data yet.</td></tr>
              <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-5">
      <div class="chart-card">
        <div class="chart-card-header">
          <div><div class="chart-card-title"><i class="fas fa-info-circle" style="color:var(--primary);"></i>ATS Score Potential</div>
          <div class="chart-card-sub">Max points available per section</div></div>
        </div>
        <div class="chart-card-body">
          <table class="table table-hover w-100">
            <thead><tr><th>Section</th><th>Max Pts</th><th>Weight</th></tr></thead>
            <tbody>
            <?php $pts=['Skills'=>['25','#10b981'],'Experience'=>['20','var(--primary)'],'Education'=>['15','#0ea5e9'],'Projects'=>['15','#8b5cf6'],'Personal Info'=>['10','#f59e0b'],'Certifications'=>['10','#ef4444'],'Extracurriculars'=>['5','#14b8a6']];
            foreach($pts as $sec=>$info): ?>
            <tr>
              <td style="color:var(--text);font-size:0.85rem;"><?=$sec?></td>
              <td><strong style="color:<?=$info[1]?>;"><?=$info[0]?> pts</strong></td>
              <td style="min-width:80px;"><div class="sbar-wrap"><div class="sbar-fill" style="width:<?=$info[0]?>%;background:<?=$info[1]?>;"></div></div></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

</div><!-- /container -->

<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala — BCA VI Sem Mini Project</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Tab switching
function showTab(id, btn){
  document.querySelectorAll('.tab-pane').forEach(t=>t.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
  document.getElementById('tab-'+id).classList.add('active');
  btn.classList.add('active');
  setTimeout(()=>window.dispatchEvent(new Event('resize')),100);
  initTables();
}

// DataTables
$.fn.dataTable.ext.errMode = 'none'; // suppress column count popup errors
function initTables(){
  const opts={pageLength:8,language:{search:'',searchPlaceholder:'Search...',lengthMenu:'Show _MENU_',paginate:{previous:'‹',next:'›'}},responsive:true};
  ['tbl-scores','tbl-mistakes','tbl-skills','tbl-sections'].forEach(id=>{
    if($('#'+id).length && !$.fn.dataTable.isDataTable('#'+id)){
      try{ $('#'+id).DataTable({...opts}); }catch(e){}
    }
  });
}

// ECharts colors — theme aware
const clr=['#0ea5e9','#10b981','#f59e0b','#ef4444','#06b6d4','#8b5cf6','#14b8a6','#f97316'];
const PRIM='#0ea5e9';
function getTheme(){return document.documentElement.getAttribute('data-theme')||'dark';}
function axisClr(){return getTheme()==='light'?'rgba(2,132,199,0.25)':'rgba(255,255,255,0.2)';}
function lblClr(){return getTheme()==='light'?'#0369a1':'rgba(255,255,255,0.55)';}
function ttBg(){return getTheme()==='light'?'#f0f9ff':'#1e2433';}
function ttTxt(){return getTheme()==='light'?'#0c2340':'#fff';}

// 1. Score Trend Line
const sc1=echarts.init(document.getElementById('scoreTrend'));
function initSc1(){sc1.setOption({
  tooltip:{trigger:'axis',backgroundColor:ttBg(),borderColor:'rgba(14,165,233,0.4)',textStyle:{color:ttTxt(),fontSize:12},formatter:p=>`<b>${p[0].axisValue}</b><br/>Score: <b style="color:#0ea5e9">${p[0].value}/100</b>`},
  grid:{left:50,right:20,top:20,bottom:40},
  xAxis:{type:'category',data:<?=json_encode($p_dates?:['No data'])?>,axisLine:{lineStyle:{color:axisClr()}},axisLabel:{color:lblClr(),fontSize:11},splitLine:{show:false}},
  yAxis:{type:'value',min:0,max:100,axisLine:{show:false},axisLabel:{color:lblClr(),fontSize:11},splitLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.1)':'rgba(255,255,255,0.05)'}}},
  series:[{data:<?=json_encode($p_scores?:[0])?>,type:'line',smooth:true,symbol:'circle',symbolSize:8,
    lineStyle:{color:PRIM,width:3},
    itemStyle:{color:PRIM,borderColor:'#fff',borderWidth:2},
    areaStyle:{color:{type:'linear',x:0,y:0,x2:0,y2:1,colorStops:[{offset:0,color:'rgba(14,165,233,0.3)'},{offset:1,color:'rgba(14,165,233,0.02)'}]}},
    markPoint:{data:[{type:'max',name:'Max',label:{color:ttTxt(),fontSize:11}},{type:'min',name:'Min',label:{color:ttTxt(),fontSize:11}}],itemStyle:{color:PRIM}}}]
});}
initSc1();

// 2. Severity Donut
const sc2=echarts.init(document.getElementById('sevDonut'));
function initSc2(){sc2.setOption({
  tooltip:{trigger:'item',backgroundColor:ttBg(),borderColor:'rgba(14,165,233,0.2)',textStyle:{color:ttTxt()},formatter:'{b}: {c} ({d}%)'},
  legend:{bottom:0,textStyle:{color:lblClr(),fontSize:11}},
  series:[{type:'pie',radius:['45%','70%'],center:['50%','45%'],
    data:[{value:<?=$mh?>,name:'High',itemStyle:{color:'#ef4444'}},{value:<?=$mm?>,name:'Medium',itemStyle:{color:'#f59e0b'}},{value:<?=$ml?>,name:'Low',itemStyle:{color:'#10b981'}}],
    label:{color:lblClr(),fontSize:11},
    emphasis:{itemStyle:{shadowBlur:10,shadowColor:'rgba(0,0,0,0.3)'}}}]
});}
initSc2();

// 3. Section Bar
const sc3=echarts.init(document.getElementById('secBar'));
function initSc3(){sc3.setOption({
  tooltip:{trigger:'axis',backgroundColor:ttBg(),borderColor:'rgba(14,165,233,0.2)',textStyle:{color:ttTxt()}},
  grid:{left:50,right:20,top:20,bottom:50},
  xAxis:{type:'category',data:<?=json_encode($p_slabels?:['No data'])?>,axisLabel:{color:lblClr(),fontSize:10,rotate:15},axisLine:{lineStyle:{color:axisClr()}},splitLine:{show:false}},
  yAxis:{type:'value',axisLabel:{color:lblClr(),fontSize:11},splitLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.1)':'rgba(255,255,255,0.05)'}}},
  series:[{type:'bar',data:<?=json_encode($p_scounts?:[0])?>,barMaxWidth:50,
    itemStyle:{borderRadius:[6,6,0,0],color:p=>clr[p.dataIndex%clr.length]},
    label:{show:true,position:'top',color:lblClr(),fontSize:11}}]
});}
initSc3();

// 4. Skills Horizontal Bar
const sc4=echarts.init(document.getElementById('skillBar'));
function initSc4(){sc4.setOption({
  tooltip:{trigger:'axis',backgroundColor:ttBg(),borderColor:'rgba(14,165,233,0.2)',textStyle:{color:ttTxt()}},
  grid:{left:110,right:50,top:10,bottom:20},
  xAxis:{type:'value',axisLabel:{color:lblClr(),fontSize:10},splitLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.1)':'rgba(255,255,255,0.05)'}}},
  yAxis:{type:'category',data:<?=json_encode(array_reverse($p_klabels)?:['No skills'])?>,axisLabel:{color:lblClr(),fontSize:11},axisLine:{lineStyle:{color:axisClr()}}},
  series:[{type:'bar',data:<?=json_encode(array_reverse($p_kcounts)?:[0])?>,barMaxWidth:28,
    itemStyle:{borderRadius:[0,6,6,0],color:{type:'linear',x:0,y:0,x2:1,y2:0,colorStops:[{offset:0,color:'rgba(14,165,233,0.4)'},{offset:1,color:'#0ea5e9'}]}},
    label:{show:true,position:'right',color:lblClr(),fontSize:10}}]
});}
initSc4();

// 5. Gauge
const sc5=echarts.init(document.getElementById('gauge'));
function initSc5(){sc5.setOption({
  series:[{type:'gauge',startAngle:200,endAngle:-20,min:0,max:100,
    splitNumber:5,radius:'88%',center:['50%','60%'],
    axisLine:{lineStyle:{width:14,color:[[0.4,new echarts.graphic.LinearGradient(0,0,1,0,[{offset:0,color:'#ef4444'},{offset:1,color:'#f59e0b'}])],[0.7,new echarts.graphic.LinearGradient(0,0,1,0,[{offset:0,color:'#f59e0b'},{offset:1,color:'#a3e635'}])],[1,'#10b981']]}},
    pointer:{length:'60%',width:5,itemStyle:{color:PRIM}},
    axisTick:{distance:-16,length:6,lineStyle:{color:axisClr(),width:1}},
    splitLine:{distance:-20,length:14,lineStyle:{color:axisClr(),width:2}},
    axisLabel:{color:lblClr(),fontSize:10,distance:-25},
    title:{offsetCenter:[0,'25%'],color:lblClr(),fontSize:12},
    detail:{valueAnimation:true,offsetCenter:[0,'55%'],color:PRIM,fontSize:26,fontWeight:'bold',formatter:'{value}/100'},
    data:[{value:<?=$avg?>,name:'Avg ATS Score'}]}]
});}
initSc5();

// 6. Radar
const sc6=echarts.init(document.getElementById('radar'));
const radarSecs=<?=json_encode(!empty($p_slabels)?$p_slabels:['Skills','Experience','Projects','Education','Certifications'])?>;
const radarVals=<?=json_encode(!empty($p_scounts)?$p_scounts:[2,3,1,2,1])?>;
const radarMax=radarVals.length?Math.max(...radarVals,1)*1.4:5;
function initSc6(){sc6.setOption({
  tooltip:{backgroundColor:ttBg(),textStyle:{color:ttTxt()}},
  radar:{indicator:radarSecs.map(n=>({name:n,max:radarMax})),center:['50%','50%'],radius:'68%',
    axisName:{color:lblClr(),fontSize:10},
    splitLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.15)':'rgba(255,255,255,0.07)'}},
    axisLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.2)':'rgba(255,255,255,0.1)'}}},
  series:[{type:'radar',data:[{value:radarVals,name:'Mistakes',
    areaStyle:{color:'rgba(14,165,233,0.15)'},
    lineStyle:{color:PRIM,width:2},
    itemStyle:{color:PRIM}}]}]
});}
initSc6();

// 7. Section Potential Bar
const sc7=echarts.init(document.getElementById('potBar'));
function initSc7(){sc7.setOption({
  tooltip:{trigger:'axis',backgroundColor:ttBg(),textStyle:{color:ttTxt()}},
  grid:{left:50,right:20,top:20,bottom:60},
  xAxis:{type:'category',data:['Skills','Experience','Education','Projects','Personal','Certif.','Extra'],axisLabel:{color:lblClr(),fontSize:10,rotate:20},axisLine:{lineStyle:{color:axisClr()}},splitLine:{show:false}},
  yAxis:{type:'value',max:30,axisLabel:{color:lblClr(),fontSize:10},splitLine:{lineStyle:{color:getTheme()==='light'?'rgba(2,132,199,0.1)':'rgba(255,255,255,0.05)'}}},
  series:[{type:'bar',data:[25,20,15,15,10,10,5],barMaxWidth:40,
    itemStyle:{borderRadius:[6,6,0,0],color:p=>clr[p.dataIndex%clr.length]},
    label:{show:true,position:'top',color:lblClr(),fontSize:10,formatter:'{c}pts'}}]
});}
// Responsive resize + theme change re-render
function reinitCharts(){initSc1();initSc2();initSc3();initSc4();initSc5();initSc6();initSc7();}
window.addEventListener('resize',()=>[sc1,sc2,sc3,sc4,sc5,sc6,sc7].forEach(c=>c.resize()));
window.addEventListener('themeChanged',()=>{ setTimeout(reinitCharts,150); });
window.addEventListener('scroll',()=>document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>50));
window.addEventListener('load',()=>{ setTimeout(()=>{ reinitCharts(); [sc1,sc2,sc3,sc4,sc5,sc6,sc7].forEach(c=>c.resize()); },400); });

</script>
</body>
</html>
