<?php
include '../includes/auth.php'; include '../includes/db.php';
$user_id=$_SESSION['user_id'];
$q=mysqli_query($conn,"SELECT m.*,r.submitted_at as rd FROM mistake_roster m JOIN resumes r ON m.resume_id=r.id WHERE m.user_id='$user_id' ORDER BY FIELD(m.severity,'high','medium','low'),m.recorded_at DESC");
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Mistake Roster — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.section-header{padding:30px 0 24px;border-bottom:1px solid var(--card-border);margin-bottom:28px;}
[data-theme="dark"] .section-header{background:linear-gradient(135deg,rgba(14,165,233,0.06),transparent);}
[data-theme="light"] .section-header{background:linear-gradient(135deg,#e0f2fe,#f0f9ff);}
.section-header h4{color:var(--text);font-weight:800;}
.section-header p{color:var(--text-muted);}
.roster-table{width:100%;border-collapse:separate;border-spacing:0;}
.roster-table thead th{background:var(--bg2);color:var(--primary);font-size:0.78rem;text-transform:uppercase;letter-spacing:0.7px;padding:14px 16px;border-bottom:2px solid var(--card-border);}
[data-theme="light"] .roster-table thead th{background:#e0f2fe;color:#0284c7;}
.roster-table tbody tr{transition:background 0.15s;}
.roster-table tbody tr:hover{background:rgba(14,165,233,0.06);}
.roster-table tbody td{padding:13px 16px;border-bottom:1px solid var(--card-border);color:var(--text);vertical-align:middle;font-size:0.88rem;}
[data-theme="light"] .roster-table tbody td{color:#0c2340;border-color:#bae6fd;}
.sev-chip{padding:4px 12px;border-radius:20px;font-size:0.74rem;font-weight:700;display:inline-block;}
.filter-bar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:20px;}
.fbtn{background:var(--card);border:1px solid var(--card-border);color:var(--text-muted);padding:7px 18px;border-radius:20px;font-size:0.82rem;font-weight:600;cursor:pointer;transition:all 0.2s;}
.fbtn:hover,.fbtn.active{background:rgba(14,165,233,0.12);border-color:var(--primary);color:var(--primary);}
[data-theme="light"] .fbtn{background:#fff;color:#0369a1;}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>
<?php include '../includes/navbar.php'; ?>

<div class="section-header">
  <div class="container">
    <h4><i class="fas fa-exclamation-triangle me-2" style="color:#ef4444;"></i>Mistake Roster</h4>
    <p class="mb-0">All detected mistakes across your resumes — fix high priority first!</p>
  </div>
</div>

<div class="container pb-5">
  <!-- Filter Buttons -->
  <div class="filter-bar">
    <button class="fbtn active" onclick="filterRows('all',this)"><i class="fas fa-list me-1"></i>All</button>
    <button class="fbtn" onclick="filterRows('high',this)" style="color:#ef4444;border-color:rgba(239,68,68,0.3);"><i class="fas fa-times-circle me-1"></i>High</button>
    <button class="fbtn" onclick="filterRows('medium',this)" style="color:#f59e0b;border-color:rgba(245,158,11,0.3);"><i class="fas fa-exclamation-circle me-1"></i>Medium</button>
    <button class="fbtn" onclick="filterRows('low',this)" style="color:#10b981;border-color:rgba(16,185,129,0.3);"><i class="fas fa-info-circle me-1"></i>Low</button>
  </div>

  <div class="glass-card p-0 overflow-hidden">
    <div class="table-responsive">
      <table class="roster-table" id="mistakeTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Section</th>
            <th>Mistake Description</th>
            <th>Severity</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
        <?php $i=1; $found=false; while($m=mysqli_fetch_assoc($q)): $found=true;
          $sev=$m['severity'];
          $sc=$sev=='high'?'#ef4444':($sev=='medium'?'#f59e0b':'#10b981');
          $icon=$sev=='high'?'times-circle':($sev=='medium'?'exclamation-circle':'info-circle');
        ?>
        <tr data-sev="<?=$sev?>">
          <td style="color:var(--text-muted);width:50px;"><?=$i++?></td>
          <td><strong style="color:var(--primary);"><?=htmlspecialchars($m['section'])?></strong></td>
          <td><i class="fas fa-<?=$icon?> me-2" style="color:<?=$sc?>;"></i><?=htmlspecialchars($m['mistake'])?></td>
          <td>
            <span class="sev-chip" style="background:<?=$sc?>22;border:1px solid <?=$sc?>55;color:<?=$sc?>;">
              <?=ucfirst($sev)?>
            </span>
          </td>
          <td style="color:var(--text-muted);font-size:0.82rem;"><?=date('d M Y',strtotime($m['rd']))?></td>
        </tr>
        <?php endwhile;
        if(!$found): ?>
        <tr><td colspan="5" class="text-center py-5" style="color:var(--text-muted);">
          <i class="fas fa-check-circle mb-2 d-block" style="font-size:2rem;color:#10b981;"></i>
          No mistakes found yet! <a href="resume_form.php" style="color:var(--primary);">Analyze a resume</a>
        </td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<button class="theme-toggle" onclick="toggleTheme()">🌙</button>
<div class="theme-tooltip">Toggle Theme</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme.js"></script>
<script>
function filterRows(sev, btn){
  document.querySelectorAll('.fbtn').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active');
  document.querySelectorAll('#mistakeTable tbody tr').forEach(r=>{
    r.style.display=(sev==='all'||r.dataset.sev===sev)?'':'none';
  });
}
window.addEventListener('scroll',()=>document.getElementById('mainNav')?.classList.toggle('scrolled',window.scrollY>50));
</script>
</body></html>
