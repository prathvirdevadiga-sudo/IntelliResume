<?php
session_start();
if(!isset($_SESSION['user_id'])||$_SESSION['user_role']!='admin'){header("Location: ../pages/login.php");exit();}
include '../includes/db.php';

// If viewing specific user
$uid = isset($_GET['uid']) ? (int)$_GET['uid'] : 0;
$user = null;
$history = []; $mistakes = []; $skills = [];

if($uid){
  $user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$uid'"));
  $history_q = mysqli_query($conn,"SELECT rh.*,r.job_category,r.input_type FROM resume_history rh JOIN resumes r ON rh.resume_id=r.id WHERE rh.user_id='$uid' ORDER BY rh.submitted_at DESC");
  while($r=mysqli_fetch_assoc($history_q)) $history[]=$r;
  $mistakes_q = mysqli_query($conn,"SELECT m.*,r.submitted_at as rd FROM mistake_roster m JOIN resumes r ON m.resume_id=r.id WHERE m.user_id='$uid' ORDER BY FIELD(m.severity,'high','medium','low')");
  while($r=mysqli_fetch_assoc($mistakes_q)) $mistakes[]=$r;
  $skills_q = mysqli_query($conn,"SELECT DISTINCT skill_name FROM skills WHERE user_id='$uid' ORDER BY skill_name");
  while($r=mysqli_fetch_assoc($skills_q)) $skills[]=$r['skill_name'];
}

// All users for dropdown
$all_users_q = mysqli_query($conn,"SELECT id,name,email FROM users WHERE role='user' ORDER BY name");
$all_users = [];
while($r=mysqli_fetch_assoc($all_users_q)) $all_users[]=$r;

$best = $history ? max(array_column($history,'score')) : 0;
$avg = $history ? round(array_sum(array_column($history,'score'))/count($history)) : 0;
$high_cnt = count(array_filter($mistakes,fn($m)=>$m['severity']=='high'));
$med_cnt = count(array_filter($mistakes,fn($m)=>$m['severity']=='medium'));
$low_cnt = count(array_filter($mistakes,fn($m)=>$m['severity']=='low'));
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>User History — Admin</title>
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
.kpi{background:var(--card);border:1px solid var(--card-border);border-radius:14px;padding:18px;border-left:4px solid;text-align:center;}
[data-theme="light"] .kpi{background:#fff;border-color:#bae6fd;}
.kpi-num{font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:800;}
.kpi-label{color:var(--text-muted);font-size:0.76rem;margin-top:4px;}
[data-theme="light"] .kpi-label{color:#0369a1;}
.chip{padding:3px 10px;border-radius:20px;font-size:0.73rem;font-weight:700;display:inline-block;}
.sbar{background:rgba(14,165,233,0.1);border-radius:4px;height:6px;overflow:hidden;min-width:60px;}
.sbar-f{height:100%;border-radius:4px;}
.skill-tag{background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.2);color:#0ea5e9;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;display:inline-block;margin:3px;}
[data-theme="light"] .skill-tag{background:#e0f2fe;border-color:#bae6fd;color:#0284c7;}
.user-select-form{background:var(--card);border:1px solid var(--card-border);border-radius:14px;padding:20px;margin-bottom:24px;}
[data-theme="light"] .user-select-form{background:#fff;border-color:#bae6fd;}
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
  <a class="s-link active" href="user_history.php"><i class="fas fa-history"></i>User History</a>
  <a class="s-link" href="problems.php"><i class="fas fa-exclamation-triangle"></i>Problems & Fixes</a>
  <div style="margin-top:auto;padding:20px;">
    <a href="../logout.php" style="display:flex;align-items:center;gap:8px;color:#ef4444;font-size:0.85rem;font-weight:600;text-decoration:none;"><i class="fas fa-sign-out-alt"></i>Logout</a>
  </div>
</div>

<div class="admin-main">
  <div class="admin-topbar">
    <h5><i class="fas fa-history me-2" style="color:var(--primary);"></i>User History Viewer</h5>
    <button onclick="toggleThemeAdmin()" style="background:var(--card);border:1px solid var(--card-border);color:var(--text);padding:6px 14px;border-radius:8px;cursor:pointer;font-size:0.8rem;">🌙 Theme</button>
  </div>

  <div class="container-fluid p-4">

    <!-- User Selector -->
    <div class="user-select-form">
      <label style="font-weight:700;color:var(--text);font-size:0.88rem;margin-bottom:10px;display:block;"><i class="fas fa-user me-2" style="color:var(--primary);"></i>Select Student to View History</label>
      <form method="GET" class="d-flex gap-3 flex-wrap">
        <select name="uid" class="form-select" style="max-width:320px;" onchange="this.form.submit()">
          <option value="">— Select a Student —</option>
          <?php foreach($all_users as $u): ?>
          <option value="<?=$u['id']?>" <?=$uid==$u['id']?'selected':''?>><?=htmlspecialchars($u['name'])?> (<?=htmlspecialchars($u['email'])?>)</option>
          <?php endforeach; ?>
        </select>
        <?php if($uid): ?>
        <a href="user_history.php" class="btn" style="background:var(--card);border:1px solid var(--card-border);color:var(--text);border-radius:10px;padding:10px 18px;font-size:0.85rem;text-decoration:none;">Clear</a>
        <?php endif; ?>
      </form>
    </div>

    <?php if($user): ?>
    <!-- User Profile Card -->
    <div class="ac mb-4">
      <div class="ac-header">
        <i class="fas fa-user-circle" style="color:var(--primary);font-size:1.2rem;"></i>
        <span class="ac-title">Student Profile</span>
      </div>
      <div style="padding:20px;">
        <div class="row g-3 align-items-center">
          <div class="col-md-6">
            <div style="display:flex;align-items:center;gap:16px;">
              <div style="width:56px;height:56px;border-radius:50%;background:rgba(14,165,233,0.15);border:2px solid rgba(14,165,233,0.3);display:flex;align-items:center;justify-content:center;">
                <span style="font-size:1.4rem;font-weight:800;color:var(--primary);"><?=strtoupper(substr($user['name'],0,1))?></span>
              </div>
              <div>
                <div style="font-weight:800;color:var(--text);font-size:1.05rem;"><?=htmlspecialchars($user['name'])?></div>
                <div style="color:var(--text-muted);font-size:0.83rem;"><?=htmlspecialchars($user['email'])?></div>
                <div style="color:var(--text-muted);font-size:0.78rem;margin-top:3px;"><i class="fas fa-calendar me-1"></i>Joined <?=date('d M Y',strtotime($user['created_at']))?></div>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="row g-2">
              <div class="col-3 text-center">
                <div style="font-family:'Space Grotesk';font-size:1.4rem;font-weight:800;color:#0ea5e9;"><?=count($history)?></div>
                <div style="font-size:0.72rem;color:var(--text-muted);">Resumes</div>
              </div>
              <div class="col-3 text-center">
                <div style="font-family:'Space Grotesk';font-size:1.4rem;font-weight:800;color:#10b981;"><?=$best?>/100</div>
                <div style="font-size:0.72rem;color:var(--text-muted);">Best Score</div>
              </div>
              <div class="col-3 text-center">
                <div style="font-family:'Space Grotesk';font-size:1.4rem;font-weight:800;color:#f59e0b;"><?=$avg?>/100</div>
                <div style="font-size:0.72rem;color:var(--text-muted);">Avg Score</div>
              </div>
              <div class="col-3 text-center">
                <div style="font-family:'Space Grotesk';font-size:1.4rem;font-weight:800;color:#ef4444;"><?=count($mistakes)?></div>
                <div style="font-size:0.72rem;color:var(--text-muted);">Mistakes</div>
              </div>
            </div>
          </div>
        </div>

        <?php if($skills): ?>
        <div style="margin-top:16px;padding-top:16px;border-top:1px solid var(--card-border);">
          <div style="font-size:0.78rem;font-weight:700;color:var(--text-muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.6px;">Detected Skills</div>
          <?php foreach($skills as $sk): ?>
          <span class="skill-tag"><?=htmlspecialchars($sk)?></span>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Score History -->
    <div class="ac">
      <div class="ac-header">
        <i class="fas fa-chart-line" style="color:#10b981;"></i>
        <span class="ac-title">Resume Score History</span>
        <span style="margin-left:auto;font-size:0.75rem;color:var(--text-muted);"><?=count($history)?> submissions</span>
      </div>
      <div class="table-responsive">
        <table class="table atbl w-100 mb-0">
          <thead><tr><th>#</th><th>Date</th><th>Job Category</th><th>Type</th><th>Score</th><th>Score Bar</th><th>Grade</th></tr></thead>
          <tbody>
          <?php if(empty($history)): ?>
          <tr><td colspan="7" class="text-center py-4" style="color:var(--text-muted);">No resume history yet.</td></tr>
          <?php else: $i=1; foreach($history as $h):
            $sc=(int)$h['score'];
            $bc=$sc>=70?'#10b981':($sc>=40?'#f59e0b':'#ef4444');
            $grade=$sc>=90?'A+':($sc>=80?'A':($sc>=70?'B+':($sc>=60?'B':($sc>=40?'C':'D'))));
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td><?=date('d M Y, h:i A',strtotime($h['submitted_at']))?></td>
            <td style="text-transform:capitalize;"><?=htmlspecialchars($h['job_category'])?></td>
            <td><span class="chip" style="background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.2);color:#0ea5e9;"><?=ucfirst($h['input_type'])?></span></td>
            <td><strong style="color:<?=$bc?>;font-size:1rem;"><?=$sc?>/100</strong></td>
            <td style="min-width:100px;"><div class="sbar"><div class="sbar-f" style="width:<?=$sc?>%;background:<?=$bc?>;"></div></div></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=$grade?></span></td>
          </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Mistakes -->
    <div class="ac">
      <div class="ac-header">
        <i class="fas fa-exclamation-triangle" style="color:#ef4444;"></i>
        <span class="ac-title">All Detected Mistakes</span>
        <div style="margin-left:auto;display:flex;gap:10px;font-size:0.78rem;">
          <span style="color:#ef4444;"><i class="fas fa-circle me-1"></i><?=$high_cnt?> High</span>
          <span style="color:#f59e0b;"><i class="fas fa-circle me-1"></i><?=$med_cnt?> Medium</span>
          <span style="color:#10b981;"><i class="fas fa-circle me-1"></i><?=$low_cnt?> Low</span>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table atbl w-100 mb-0">
          <thead><tr><th>#</th><th>Section</th><th>Problem Description</th><th>Severity</th><th>Suggested Fix</th><th>Date</th></tr></thead>
          <tbody>
          <?php if(empty($mistakes)): ?>
          <tr><td colspan="6" class="text-center py-4" style="color:var(--text-muted);">No mistakes detected. Great job! 🎉</td></tr>
          <?php else: $i=1; foreach($mistakes as $m):
            $sev=$m['severity'];
            $bc=$sev=='high'?'#ef4444':($sev=='medium'?'#f59e0b':'#10b981');
            $fix=[
              'Skills'=>'Add more relevant ATS keywords matching the job description.',
              'Experience'=>'Include internships, part-time jobs or freelance work with specific achievements.',
              'Education'=>'Mention CGPA, relevant subjects and academic achievements clearly.',
              'Projects'=>'Add 2-3 projects with tech stack used, your role and the outcome.',
              'Certifications'=>'Add online certifications from Coursera, NPTEL or Google.',
              'Personal Info'=>'Ensure name, email, phone, LinkedIn and location are complete.',
              'Extracurriculars'=>'Mention NSS, sports, clubs or volunteer activities.',
            ][$m['section']] ?? 'Review and improve this section based on job requirements.';
          ?>
          <tr>
            <td style="color:var(--text-muted);"><?=$i++?></td>
            <td><strong style="color:#0ea5e9;"><?=htmlspecialchars($m['section'])?></strong></td>
            <td style="max-width:200px;"><?=htmlspecialchars($m['description'])?></td>
            <td><span class="chip" style="background:<?=$bc?>22;border:1px solid <?=$bc?>55;color:<?=$bc?>;"><?=ucfirst($sev)?></span></td>
            <td style="color:var(--text-muted);font-size:0.82rem;max-width:200px;"><?=$fix?></td>
            <td style="color:var(--text-muted);font-size:0.78rem;"><?=date('d M Y',strtotime($m['rd']))?></td>
          </tr>
          <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php elseif(!$uid): ?>
    <div class="text-center py-5" style="color:var(--text-muted);">
      <i class="fas fa-user-clock" style="font-size:3rem;color:rgba(14,165,233,0.3);margin-bottom:16px;display:block;"></i>
      <div style="font-size:1rem;font-weight:600;">Select a student from the dropdown above to view their full history</div>
    </div>
    <?php endif; ?>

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
