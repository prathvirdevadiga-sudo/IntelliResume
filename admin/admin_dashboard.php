<?php
session_start();
if(!isset($_SESSION['user_id'])||$_SESSION['user_role']!='admin'){header("Location: ../pages/login.php");exit();}
include '../includes/db.php';

$total_users = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM users WHERE role='user'"))['t'];
$total_resumes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM resumes"))['t'];
$total_mistakes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster"))['t'];
$avg_score = round(mysqli_fetch_assoc(mysqli_query($conn,"SELECT AVG(score) as t FROM resumes"))['t']??0);
$high_mistakes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM mistake_roster WHERE severity='high'"))['t'];

// All users with resume count and best score
$all_users = mysqli_query($conn,"SELECT u.id,u.name,u.email,u.role,u.created_at,
  COUNT(DISTINCT r.id) as resume_count,
  MAX(r.score) as best_score,
  AVG(r.score) as avg_score,
  COUNT(DISTINCT m.id) as mistake_count
  FROM users u
  LEFT JOIN resumes r ON u.id=r.user_id
  LEFT JOIN mistake_roster m ON u.id=m.user_id
  WHERE u.role='user'
  GROUP BY u.id ORDER BY u.created_at DESC");

// Recent activity
$recent = mysqli_query($conn,"SELECT u.name,r.score,r.job_category,r.created_at,r.input_type
  FROM resumes r JOIN users u ON r.user_id=u.id
  ORDER BY r.created_at DESC LIMIT 8");

// High priority mistakes summary
$high_mist = mysqli_query($conn,"SELECT u.name,m.section,m.description,m.severity,m.recorded_at
  FROM mistake_roster m JOIN users u ON m.user_id=u.id
  WHERE m.severity='high' ORDER BY m.recorded_at DESC LIMIT 10");
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin Dashboard — IntelliResume</title>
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
[data-theme="light"] .sidebar-brand span{color:#0369a1;}
.s-link{display:flex;align-items:center;gap:10px;padding:10px 20px;color:var(--text-muted);font-size:0.87rem;font-weight:600;text-decoration:none;border-radius:0;transition:all 0.2s;border-left:3px solid transparent;margin:2px 0;}
[data-theme="light"] .s-link{color:#0369a1;}
.s-link:hover,.s-link.active{color:var(--primary);background:rgba(14,165,233,0.08);border-left-color:var(--primary);}
.s-link i{width:18px;text-align:center;}

.admin-main{margin-left:240px;min-height:100vh;}
.admin-topbar{background:var(--card);border-bottom:1px solid var(--card-border);padding:16px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
[data-theme="light"] .admin-topbar{background:#fff;border-color:#bae6fd;}
.admin-topbar h5{margin:0;color:var(--text);font-weight:700;font-size:1rem;}
[data-theme="light"] .admin-topbar h5{color:#0c2340;}

.kpi{background:var(--card);border:1px solid var(--card-border);border-radius:16px;padding:22px 20px;border-left:4px solid;}
[data-theme="light"] .kpi{background:#fff;border-color:#bae6fd;}
.kpi-num{font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:800;line-height:1;}
.kpi-label{color:var(--text-muted);font-size:0.78rem;margin-top:5px;}
[data-theme="light"] .kpi-label{color:#0369a1;}

.ac{background:var(--card);border:1px solid var(--card-border);border-radius:16px;overflow:hidden;}
[data-theme="light"] .ac{background:#fff;border-color:#bae6fd;}
.ac-header{padding:16px 20px;border-bottom:1px solid var(--card-border);display:flex;align-items:center;gap:8px;}
[data-theme="light"] .ac-header{border-color:#bae6fd;}
.ac-title{font-weight:700;color:var(--text);font-size:0.9rem;}
[data-theme="light"] .ac-title{color:#0c2340;}
.ac-body{padding:0;}

table.atbl thead th{background:var(--bg2);color:var(--primary);font-size:0.76rem;text-transform:uppercase;letter-spacing:0.6px;padding:12px 16px;border:none;font-weight:700;}
[data-theme="light"] table.atbl thead th{background:#e0f2fe;color:#0284c7;}
table.atbl tbody td{padding:12px 16px;border-bottom:1px solid var(--card-border);color:var(--text);font-size:0.85rem;vertical-align:middle;}
[data-theme="light"] table.atbl tbody td{color:#0c2340;border-color:#e0f2fe;}
table.atbl tbody tr:hover td{background:rgba(14,165,233,0.04);}
table.atbl tbody tr:last-child td{border-bottom:none;}

.chip{padding:3px 10px;border-radius:20px;font-size:0.73rem;font-weight:700;display:inline-block;}
.sbar{background:rgba(14,165,233,0.1);border-radius:4px;height:6px;overflow:hidden;min-width:60px;}
.sbar-f{height:100%;border-radius:4px;}

.badge-role{background:rgba(14,165,233,0.12);border:1px solid rgba(14,165,233,0.3);color:#0ea5e9;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:700;}
.view-btn{background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.25);color:#0ea5e9;padding:5px 14px;border-radius:8px;font-size:0.78rem;font-weight:600;text-decoration:none;transition:all 0.2s;}
.view-btn:hover{background:rgba(14,165,233,0.2);color:#0ea5e9;}

@media(max-width:768px){.admin-sidebar{display:none;}.admin-main{margin-left:0;}}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>

<!-- Sidebar -->
<div class="admin-sidebar">
  <div class="sidebar-brand">
    <h5><i class="fas fa-shield-alt me-2"></i>IntelliResume</h5>
    <span>Admin Control Panel</span>
  </div>
  <a class="s-link active" href="admin_dashboard.php"><i class="fas fa-home"></i>Dashboard</a>
  <a class="s-link" href="manage_users.php"><i class="fas fa-users"></i>All Users</a>
  <a class="s-link" href="manage_resumes.php"><i class="fas fa-file-alt"></i>All Resumes</a>
  <a class="s-link" href="user_history.php"><i class="fas fa-history"></i>User History</a>
  <a class="s-link" href="problems.php"><i class="fas fa-exclamation-triangle"></i>Problems & Fixes</a>
  <div style="margin-top:auto;padding:20px;">
    <a href="../logout.php" style="display:flex;align-items:center;gap:8px;color:#ef4444;font-size:0.85rem;font-weight:600;text-decoration:none;">
      <i class="fas fa-sign-out-alt"></i>Logout
    </a>
  </div>
</div>

<!-- Main Content -->
<div class="admin-main">
  <div class="admin-topbar">
    <h5><i class="fas fa-home me-2" style="color:var(--primary);"></i>Admin Dashboard</h5>
    <div style="display:flex;align-items:center;gap:14px;">
      <span style="color:var(--text-muted);font-size:0.82rem;"><i class="fas fa-user-shield me-1" style="color:var(--primary);"></i>Admin: <?=htmlspecialchars($_SESSION['user_name']??'Admin')?></span>
      <button onclick="toggleThemeAdmin()" style="background:var(--card);border:1px solid var(--card-border);color:var(--text);padding:6px 14px;border-radius:8px;cursor:pointer;font-size:0.8rem;">🌙 Theme</button>
    </div>
  </div>

  <div class="container-fluid p-4">

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-xl-3">
        <div class="kpi" style="border-left-color:#0ea5e9;">
          <div class="kpi-num" style="color:#0ea5e9;"><?=$total_users?></div>
          <div class="kpi-label"><i class="fas fa-users me-1"></i>Total Students</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi" style="border-left-color:#10b981;">
          <div class="kpi-num" style="color:#10b981;"><?=$total_resumes?></div>
          <div class="kpi-label"><i class="fas fa-file-alt me-1"></i>Resumes Submitted</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi" style="border-left-color:#f59e0b;">
          <div class="kpi-num" style="color:#f59e0b;"><?=$avg_score?><small style="font-size:1rem;">/100</small></div>
          <div class="kpi-label"><i class="fas fa-star me-1"></i>Average ATS Score</div>
        </div>
      </div>
      <div class="col-6 col-xl-3">
        <div class="kpi" style="border-left-color:#ef4444;">
          <div class="kpi-num" style="color:#ef4444;"><?=$high_mistakes?></div>
          <div class="kpi-label"><i class="fas fa-exclamation-triangle me-1"></i>High Priority Mistakes</div>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- All Students -->
      <div class="col-12">
        <div class="ac">
          <div class="ac-header">
            <i class="fas fa-users" style="color:var(--primary);"></i>
            <span class="ac-title">All Registered Students</span>
            <a href="manage_users.php" style="margin-left:auto;font-size:0.78rem;color:var(--primary);text-decoration:none;">View All →</a>
          </div>
          <div class="ac-body table-responsive">
            <table class="table atbl w-100 mb-0">
              <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Resumes</th><th>Best Score</th><th>Avg Score</th><th>Mistakes</th><th>Joined</th><th>Action</th></tr></thead>
              <tbody>
              <?php $i=1; while($u=mysqli_fetch_assoc($all_users)):
                $bs=(int)($u['best_score']??0);
                $as=round($u['avg_score']??0);
                $bc=$bs>=70?'#10b981':($bs>=40?'#f59e0b':'#ef4444');
              ?>
              <tr>
                <td style="color:var(--text-muted);"><?=$i++?></td>
                <td><strong><?=htmlspecialchars($u['name'])?></strong></td>
                <td style="color:var(--text-muted);font-size:0.82rem;"><?=htmlspecialchars($u['email'])?></td>
                <td><span style="color:var(--primary);font-weight:700;"><?=$u['resume_count']?></span></td>
                <td>
                  <strong style="color:<?=$bc?>;"><?=$bs?>/100</strong>
                  <div class="sbar mt-1"><div class="sbar-f" style="width:<?=$bs?>%;background:<?=$bc?>;"></div></div>
                </td>
                <td style="color:var(--text-muted);"><?=$as?>/100</td>
                <td><span class="chip" style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#ef4444;"><?=$u['mistake_count']?> issues</span></td>
                <td style="color:var(--text-muted);font-size:0.8rem;"><?=date('d M Y',strtotime($u['created_at']))?></td>
                <td>
                  <a href="user_history.php?uid=<?=$u['id']?>" class="view-btn"><i class="fas fa-eye me-1"></i>View</a>
                </td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="col-md-6">
        <div class="ac">
          <div class="ac-header">
            <i class="fas fa-clock" style="color:#10b981;"></i>
            <span class="ac-title">Recent Resume Submissions</span>
          </div>
          <div class="ac-body table-responsive">
            <table class="table atbl w-100 mb-0">
              <thead><tr><th>Student</th><th>Category</th><th>Score</th><th>Type</th><th>Date</th></tr></thead>
              <tbody>
              <?php while($r=mysqli_fetch_assoc($recent)):
                $sc=(int)$r['score'];
                $bc=$sc>=70?'#10b981':($sc>=40?'#f59e0b':'#ef4444');
              ?>
              <tr>
                <td><strong><?=htmlspecialchars($r['name'])?></strong></td>
                <td style="color:var(--text-muted);text-transform:capitalize;"><?=$r['job_category']?></td>
                <td><strong style="color:<?=$bc?>;"><?=$sc?>/100</strong></td>
                <td><span class="chip" style="background:rgba(14,165,233,0.1);border:1px solid rgba(14,165,233,0.2);color:#0ea5e9;"><?=ucfirst($r['input_type'])?></span></td>
                <td style="color:var(--text-muted);font-size:0.8rem;"><?=date('d M Y',strtotime($r['created_at']))?></td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- High Priority Mistakes -->
      <div class="col-md-6">
        <div class="ac">
          <div class="ac-header">
            <i class="fas fa-exclamation-triangle" style="color:#ef4444;"></i>
            <span class="ac-title">High Priority Mistakes (All Users)</span>
            <a href="problems.php" style="margin-left:auto;font-size:0.78rem;color:#ef4444;text-decoration:none;">Fix All →</a>
          </div>
          <div class="ac-body table-responsive">
            <table class="table atbl w-100 mb-0">
              <thead><tr><th>Student</th><th>Section</th><th>Problem</th><th>Date</th></tr></thead>
              <tbody>
              <?php while($m=mysqli_fetch_assoc($high_mist)): ?>
              <tr>
                <td><strong><?=htmlspecialchars($m['name'])?></strong></td>
                <td><span style="color:#0ea5e9;font-weight:600;"><?=htmlspecialchars($m['section'])?></span></td>
                <td style="color:var(--text-muted);font-size:0.82rem;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?=htmlspecialchars($m['description'])?></td>
                <td style="color:var(--text-muted);font-size:0.78rem;"><?=date('d M',strtotime($m['recorded_at']))?></td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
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
