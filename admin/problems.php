<?php
session_start();
if(!isset($_SESSION['user_id'])||$_SESSION['user_role']!='admin'){header("Location: ../pages/login.php");exit();}
include '../includes/db.php';

// Filter
$sev_filter = $_GET['sev']??'all';
$sec_filter = $_GET['sec']??'all';

$where = "WHERE 1=1";
if($sev_filter!='all') $where.=" AND m.severity='".mysqli_real_escape_string($conn,$sev_filter)."'";
if($sec_filter!='all') $where.=" AND m.section='".mysqli_real_escape_string($conn,$sec_filter)."'";

$problems = mysqli_query($conn,"SELECT m.*,u.name,u.email,r.job_category,r.score,r.submitted_at as rd
  FROM mistake_roster m
  JOIN users u ON m.user_id=u.id
  JOIN resumes r ON m.resume_id=r.id
  $where
  ORDER BY FIELD(m.severity,'high','medium','low'),m.recorded_at DESC");

$total_h = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE severity='high'"))['t'];
$total_m = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE severity='medium'"))['t'];
$total_l = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE severity='low'"))['t'];

// Sections for filter
$sections_q = mysqli_query($conn,"SELECT DISTINCT section FROM mistake_roster ORDER BY section");
$sections = [];
while($r=mysqli_fetch_assoc($sections_q)) $sections[]=$r['section'];

// Fix suggestions per section
$fixes = [
  'Skills'=>['Add more ATS keywords that match the job description exactly.','Include both technical and soft skills relevant to the job category.','List skills in a dedicated Skills section — not buried in paragraphs.'],
  'Experience'=>['Include internship details with company name, duration and role.','Add specific achievements with numbers — e.g. "Managed 3 projects".','Use action verbs: Developed, Designed, Implemented, Managed, Led.'],
  'Education'=>['Mention CGPA or percentage — recruiters look for this.','Add relevant subjects and academic projects.','Include semester, year and college name clearly.'],
  'Projects'=>['Add at least 2-3 projects with tech stack, your role and outcome.','Include GitHub link or project demo link if available.','Describe what problem the project solved.'],
  'Certifications'=>['Add certifications from Coursera, NPTEL, Google, Microsoft.','Include certification name, issuer and year completed.','Even internship completion certificates count!'],
  'Personal Info'=>['Ensure name, email, phone number are at the very top.','Add LinkedIn profile URL and GitHub if applicable.','Location (city/state) should be clearly mentioned.'],
  'Extracurriculars'=>['Add NSS, sports, college clubs or cultural events.','Mention any leadership roles — CR, event organizer etc.','Volunteer work and community service count as extracurriculars.'],
];
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Problems & Fixes — Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
<style>
[data-theme="dark"] body{background:#040d1a;}
[data-theme="light"] body{background:#f0f9ff;}
.admin-sidebar{width:240px;min-height:100vh;background:var(--bg2);border-right:1px solid var(--card-border);position:fixed;top:0;left:0;z-index:100;padding:24px 0;display:flex;flex-direction:column;}
[data-theme="light"] .admin-sidebar{background:#fff;border-color:#bae6fd;}
.sidebar-brand{padding:0 20px 24px;border-bottom:1px solid var(--card-border);margin-bottom:16px;}
[data-theme="light"] .sidebar-brand{border-color:#bae6fd;}
.sidebar-brand h5{color:var(--primary);font-weight:800;margin:0;font-size:1.1rem;}
.sidebar-brand span{color:var(--text-muted);font-size:0.75rem;}
.s-link{display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--text-muted);font-size:0.87rem;font-weight:600;text-decoration:none;border-left:3px solid transparent;transition:all 0.2s;margin:2px 0;}
[data-theme="light"] .s-link{color:#0369a1;}
.s-link:hover,.s-link.active{color:var(--primary);background:rgba(14,165,233,0.08);border-left-color:var(--primary);}
.s-link i{width:18px;text-align:center;}
.admin-main{margin-left:240px;min-height:100vh;}
.admin-topbar{background:var(--card);border-bottom:1px solid var(--card-border);padding:16px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
[data-theme="light"] .admin-topbar{background:#fff;border-color:#bae6fd;}
.admin-topbar h5{margin:0;color:var(--text);font-weight:700;}
[data-theme="light"] .admin-topbar h5{color:#0c2340;}
.ac{background:var(--card);border:1px solid var(--card-border);border-radius:16px;overflow:hidden;margin-bottom:22px;}
[data-theme="light"] .ac{background:#fff;border-color:#bae6fd;}
.ac-header{padding:16px 20px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;gap:8px;}
[data-theme="light"] .ac-header{border-color:#bae6fd;}
.ac-title{font-weight:700;color:var(--text);font-size:0.9rem;}
[data-theme="light"] .ac-title{color:#0c2340;}
table.atbl thead th{background:var(--bg2);color:var(--primary);font-size:0.76rem;text-transform:uppercase;letter-spacing:0.6px;padding:12px 16px;border:none;font-weight:700;}
[data-theme="light"] table.atbl thead th{background:#e0f2fe;color:#0284c7;}
table.atbl tbody td{padding:12px 16px;border-bottom:1px solid var(--card-border);color:var(--text);font-size:0.85rem;vertical-align:middle;}
[data-theme="light"] table.atbl tbody td{color:#0c2340;border-color:#e0f2fe;}
table.atbl tbody tr:last-child td{border-bottom:none;}
.chip{padding:3px 10px;border-radius:20px;font-size:0.73rem;font-weight:700;display:inline-block;}
.kpi{background:var(--card);border:1px solid var(--card-border);border-radius:14px;padding:18px 20px;border-left:4px solid;}
[data-theme="light"] .kpi{background:#fff;border-color:#bae6fd;}
.kpi-num{font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:800;}
.kpi-label{color:var(--text-muted);font-size:0.76rem;margin-top:4px;}
[data-theme="light"] .kpi-label{color:#0369a1;}
.filter-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:22px;align-items:center;}
.fbtn{background:var(--card);border:1px solid var(--card-border);color:var(--text-muted);padding:7px 16px;border-radius:20px;font-size:0.82rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all 0.2s;display:inline-block;}
[data-theme="light"] .fbtn{background:#fff;color:#0369a1;border-color:#bae6fd;}
.fbtn:hover,.fbtn.active{background:rgba(14,165,233,0.12);border-color:var(--primary);color:var(--primary);}
.fix-card{background:rgba(16,185,129,0.06);border:1px solid rgba(16,185,129,0.2);border-radius:12px;padding:16px 18px;margin-bottom:16px;}
[data-theme="light"] .fix-card{background:#f0fdf4;border-color:#86efac;}
.fix-card h6{color:#10b981;font-weight:700;margin-bottom:10px;font-size:0.88rem;}
.fix-card li{color:var(--text-muted);font-size:0.84rem;margin-bottom:5px;line-height:1.6;}
[data-theme="light"] .fix-card li{color:#166534;}
@media(max-width:768px){.admin-sidebar{display:none;}.admin-main{margin-left:0;}}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>

<div class="admin-sidebar">
  <div class="sidebar-brand">
    <h5><i class="fas fa-shield-alt me-2"></i>IntelliResume</h5>
    <span>Admin Control Panel</span>
  </div>
  <a class="s-link" href="admin_dashboard.php"><i class="fas fa-home"></i>Dashboard</a>
  <a class="s-link" href="manage_users.php"><i class="fas fa-users"></i>All Users</a>
  <a class="s-link" href="manage_resumes.php"><i class="fas fa-file-alt"></i>All Resumes</a>
  <a class="s-link" href="user_history.php"><i class="fas fa-history"></i>User History</a>
  <a class="s-link active" href="problems.php"><i class="fas fa-exclamation-triangle"></i>Problems & Fixes</a>
  <div style="margin-top:auto;padding:20px;">
    <a href="../logout.php" style="display:flex;align-items:center;gap:8px;color:#ef4444;font-size:0.85rem;font-weight:600;text-decoration:none;"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</div>

<div class="admin-main">
  <div class="admin-topbar">
    <h5><i class="fas fa-exclamation-triangle me-2" style="color:#ef4444;"></i>Problems & Fix Suggestions</h5>
    <button onclick="toggleThemeAdmin()" style="background:var(--card);border:1px solid var(--card-border);color:var(--text);padding:6px 14px;border-radius:8px;cursor:pointer;font-size:0.8rem;">🌙 Theme</button>
  </div>

  <div class="container-fluid p-4">

    <!-- KPIs -->
    <div class="row g-3 mb-4">
      <div class="col-4">
        <div class="kpi" style="border-left-color:#ef4444;">
          <div class="kpi-num" style="color:#ef4444;"><?=$total_h?></div>
          <div class="kpi-label"><i class="fas fa-times-circle me-1"></i>High Priority</div>
        </div>
      </div>
      <div class="col-4">
        <div class="kpi" style="border-left-color:#f59e0b;">
          <div class="kpi-num" style="color:#f59e0b;"><?=$total_m?></div>
          <div class="kpi-label"><i class="fas fa-exclamation-circle me-1"></i>Medium Priority</div>
        </div>
      </div>
      <div class="col-4">
        <div class="kpi" style="border-left-color:#10b981;">
          <div class="kpi-num" style="color:#10b981;"><?=$total_l?></div>
          <div class="kpi-label"><i class="fas fa-info-circle me-1"></i>Low Priority</div>
        </div>
      </div>
    </div>

    <!-- Fix Guide -->
    <div class="ac mb-4">
      <div class="ac-header">
        <i class="fas fa-lightbulb" style="color:#f59e0b;"></i>
        <span class="ac-title">Admin Fix Guide — What to Tell Students</span>
      </div>
      <div style="padding:20px;">
        <div class="row g-3">
          <?php foreach($fixes as $sec=>$tips): ?>
          <div class="col-md-6 col-xl-4">
            <div class="fix-card">
              <h6><i class="fas fa-tools me-2"></i><?=$sec?></h6>
              <ul style="margin:0;padding-left:16px;">
                <?php foreach($tips as $tip): ?>
                <li><?=$tip?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- Filter Bar -->
    <div class="filter-bar">
      <span style="color:var(--text-muted);font-size:0.82rem;font-weight:600;">Filter by Severity:</span>
      <a href="problems.php?sev=all&sec=<?=$sec_filter?>" class="fbtn <?=$sev_filter=='all'?'active':''?>">All</a>
      <a href="problems.php?sev=high&sec=<?=$sec_filter?>" class="fbtn <?=$sev_filter=='high'?'active':''?>" style="color:#ef4444;border-color:rgba(239,68,68,0.3);">🔴 High</a>
      <a href="problems.php?sev=medium&sec=<?=$sec_filter?>" class="fbtn <?=$sev_filter=='medium'?'active':''?>" style="color:#f59e0b;border-color:rgba(245,158,11,0.3);">🟡 Medium</a>
      <a href="problems.php?sev=low&sec=<?=$sec_filter?>" class="fbtn <?=$sev_filter=='low'?'active':''?>" style="color:#10b981;border-color:rgba(16,185,129,0.3);">🟢 Low</a>

      <?php if(!empty($sections)): ?>
      <span style="color:var(--text-muted);font-size:0.82rem;font-weight:600;margin-left:8px;">Section:</span>
      <a href="problems.php?sev=<?=$sev_filter?>&sec=all" class="fbtn <?=$sec_filter=='all'?'active':''?>">All Sections</a>
      <?php foreach($sections as $s): ?>
      <a href="problems.php?sev=<?=$sev_filter?>&sec=<?=urlencode($s)?>" class="fbtn <?=$sec_filter==$s?'active':''?>"><?=$s?></a>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Problems Table -->
    <div class="ac">
      <div class="ac-header">
        <i class="fas fa-bug" style="color:#ef4444;"></i>
        <span class="ac-title">All Detected Problems</span>
        <span style="margin-left:auto;font-size:0.75rem;color:var(--text-muted);">Showing: <?=$sev_filter=='all'?'All':ucfirst($sev_filter)?> severity <?=$sec_filter!='all'?'— '.$sec_filter:''?></span>
      </div>
      <div class="table-responsive">
        <table class="table atbl w-100 mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Student</th>
              <th>Section</th>
              <th>Problem</th>
              <th>Severity</th>
              <th>ATS Score</th>
              <th>Suggested Fix</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
          <?php
          $i=1; $found=false;
          while($p=mysqli_fetch_assoc($problems)):
            $found=true;
            $sev=$p['severity'];
            $bc=$sev=='high'?'#ef4444':($sev=='medium'?'#f59e0b':'#10b981');
            $sc=(int)$p['score'];
            $sbc=$sc>=70?'#10b981':($sc>=40?'#f59e0b':'#ef4444');
            $fix=$fixes[$p['section']][0] ?? 'Review and improve this section.';
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td>
              <strong><?=htmlspecialchars($p['name'])?></strong>
              <div style="font-size:0.75rem;color:var(--text-muted);"><?=htmlspecialchars($p['email'])?></div>
            </td>
            <td><strong style="color:#0ea5e9;"><?=htmlspecialchars($p['section'])?></strong></td>
            <td style="max-width:180px;font-size:0.82rem;"><?=htmlspecialchars($p['description'])?></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=ucfirst($sev)?></span></td>
            <td><strong style="color:<?=$sbc?>;"><?=$sc?>/100</strong></td>
            <td style="max-width:180px;font-size:0.8rem;color:var(--text-muted);"><?=$fix?></td>
            <td style="font-size:0.78rem;color:var(--text-muted);"><?=date('d M Y',strtotime($p['recorded_at']))?></td>
            <td><a href="user_history.php?uid=<?=$p['user_id']?>" class="view-btn" style="background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.25);color:#0ea5e9;padding:5px 12px;border-radius:8px;font-size:0.77rem;font-weight:600;text-decoration:none;"><i class="fas fa-eye me-1"></i>History</a></td>
          </tr>
          <?php endwhile; if(!$found): ?>
          <tr><td colspan="9" class="text-center py-5" style="color:var(--text-muted);">
            <i class="fas fa-check-circle" style="font-size:2rem;color:#10b981;display:block;margin-bottom:10px;"></i>
            No problems found for this filter!
          </td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleThemeAdmin(){
  const cur=document.documentElement.getAttribute('data-theme');
  const next=cur==='dark'?'light':'dark';
  document.documentElement.setAttribute('data-theme',next);
  localStorage.setItem('ir_theme',next);
}
</script>
</body></html>
