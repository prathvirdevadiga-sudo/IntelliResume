<?php
session_start();
if(!isset($_SESSION['user_id'])||$_SESSION['user_role']!='admin'){header("Location: ../pages/login.php");exit();}
include '../includes/db.php';
if(isset($_GET['delete'])){$id=intval($_GET['delete']);mysqli_query($conn,"DELETE FROM resumes WHERE id='$id'");header("Location: manage_resumes.php");exit();}
$all=mysqli_query($conn,"SELECT r.*,u.name as uname,u.email FROM resumes r JOIN users u ON r.user_id=u.id ORDER BY r.submitted_at DESC");
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Manage Resumes - Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
</head><body>
<nav class="navbar navbar-expand-lg" id="mainNav"><div class="container">
  <a class="navbar-brand" href="admin_dashboard.php"><i class="fas fa-shield-alt me-2"></i>Admin<span>Panel</span></a>
  <div class="collapse navbar-collapse"><ul class="navbar-nav ms-auto gap-1">
    <li><a class="nav-link" href="admin_dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
    <li><a class="nav-link" href="manage_users.php"><i class="fas fa-users me-1"></i>Users</a></li>
    <li><a class="nav-link active" href="manage_resumes.php"><i class="fas fa-file-alt me-1"></i>Resumes</a></li>
    <li><a class="nav-link" href="../logout.php" style="color:#f87171!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
  </ul></div>
</div></nav>
<div class="section-header"><div class="container"><h4><i class="fas fa-file-alt me-2"></i>Manage Resumes</h4></div></div>
<div class="container py-4"><div class="glass-card p-4"><div class="table-responsive">
<table class="table table-hover"><thead><tr><th>#</th><th>User</th><th>Type</th><th>Score</th><th>Date</th><th>Action</th></tr></thead>
<tbody><?php $i=1;while($r=mysqli_fetch_assoc($all)):$s=$r['score'];$c=$s>=70?'success':($s>=40?'warning':'danger');?>
<tr><td style="color:rgba(255,255,255,0.4);"><?=$i++?></td>
<td style="color:#fff;"><?=htmlspecialchars($r['uname'])?><br><small style="color:rgba(255,255,255,0.4);"><?=htmlspecialchars($r['email'])?></small></td>
<td><span class="badge bg-primary"><?=ucfirst($r['input_type'])?></span></td>
<td><span class="badge bg-<?=$c?>"><?=$s?>/100</span></td>
<td style="color:rgba(255,255,255,0.4);font-size:0.85rem;"><?=date('d M Y',strtotime($r['submitted_at']))?></td>
<td><a href="?delete=<?=$r['id']?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></td>
</tr><?php endwhile;?>
</tbody></table>
</div></div></div>
<footer>&copy; 2026 IntelliResume Admin</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>window.addEventListener('scroll',()=>document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>50));</script>
</body></html>
