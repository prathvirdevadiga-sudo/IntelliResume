<?php
include '../includes/auth.php'; include '../includes/db.php';
$user_id=$_SESSION['user_id'];
$q=mysqli_query($conn,"SELECT r.*,rh.score as hs FROM resume_history rh JOIN resumes r ON rh.resume_id=r.id WHERE rh.user_id='$user_id' ORDER BY rh.submitted_at DESC");
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Resume History - IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
</head><body>
<nav class="navbar navbar-expand-lg" id="mainNav"><div class="container">
  <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
  <div class="collapse navbar-collapse"><ul class="navbar-nav ms-auto gap-1">
    <li><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
    <li><a class="nav-link active" href="resume_history.php"><i class="fas fa-history me-1"></i>History</a></li>
    <li><a class="nav-link" href="analytics.php"><i class="fas fa-chart-bar me-1"></i>Analytics</a></li>
    <li><a class="nav-link" href="../logout.php" style="color:#f87171!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
  </ul></div>
</div></nav>
<div class="section-header"><div class="container">
  <h4><i class="fas fa-history me-2" style="color:var(--primary);"></i>Resume History</h4>
  <p class="mb-0" style="color:rgba(255,255,255,0.5);">All your previous resume analyses</p>
</div></div>
<div class="container py-4"><div class="glass-card p-4"><div class="table-responsive">
<table class="table table-hover"><thead><tr><th>#</th><th>Type</th><th>Score</th><th>Date</th><th>Actions</th></tr></thead>
<tbody><?php $i=1;$f=false;while($r=mysqli_fetch_assoc($q)):$f=true;$s=$r['hs'];$c=$s>=70?'success':($s>=40?'warning':'danger');?>
<tr><td style="color:rgba(255,255,255,0.4);"><?=$i++?></td>
<td><span class="badge bg-primary"><?=ucfirst($r['input_type'])?></span></td>
<td><span class="badge bg-<?=$c?> fs-6"><?=$s?>/100</span></td>
<td style="color:rgba(255,255,255,0.6);font-size:0.88rem;"><?=date('d M Y',strtotime($r['submitted_at']))?></td>
<td><a href="resume_result.php?id=<?=$r['id']?>" class="btn btn-sm btn-outline-light me-1" style="font-size:0.78rem;">View</a>
<a href="create_resume.php?prefill=<?=$r['id']?>" class="btn btn-sm btn-success" style="font-size:0.78rem;">Download</a></td>
</tr><?php endwhile;if(!$f):?><tr><td colspan="5" class="text-center py-4" style="color:rgba(255,255,255,0.3);">No history yet. <a href="resume_form.php" style="color:var(--primary);">Analyze your first resume!</a></td></tr><?php endif;?>
</tbody></table>
</div></div></div>
<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>window.addEventListener('scroll',()=>document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>50));</script>
</body></html>
