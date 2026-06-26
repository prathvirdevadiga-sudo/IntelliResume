<?php
$current=basename($_SERVER['PHP_SELF']);
$role=$_SESSION['user_role']??'user';
?>
<nav class="navbar navbar-expand-lg" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <span class="brand-icon"><i class="fas fa-brain"></i></span>
      Intelli<span class="brand-white">Resume</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <i class="fas fa-bars" style="color:white;"></i>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-center gap-1">
        <li><a class="nav-link <?=$current=='dashboard.php'?'active':''?>" href="dashboard.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li><a class="nav-link <?=$current=='resume_form.php'?'active':''?>" href="resume_form.php"><i class="fas fa-search me-1"></i>Analyze</a></li>
        <li><a class="nav-link <?=$current=='upload_resume.php'?'active':''?>" href="upload_resume.php"><i class="fas fa-upload me-1"></i>Upload</a></li>
        <li><a class="nav-link <?=$current=='create_resume.php'?'active':''?>" href="create_resume.php"><i class="fas fa-file-alt me-1"></i>Create</a></li>
        <li><a class="nav-link <?=$current=='resume_history.php'?'active':''?>" href="resume_history.php"><i class="fas fa-history me-1"></i>History</a></li>
        <li><a class="nav-link <?=$current=='mistake_roster.php'?'active':''?>" href="mistake_roster.php"><i class="fas fa-exclamation-triangle me-1"></i>Mistakes</a></li>
        <li><a class="nav-link <?=$current=='analytics.php'?'active':''?>" href="analytics.php"><i class="fas fa-chart-bar me-1"></i>Analytics</a></li>
        <?php if($role=='admin'): ?>
        <li><a class="nav-link" href="../admin/admin_dashboard.php" style="color:#f59e0b!important;"><i class="fas fa-shield-alt me-1"></i>Admin</a></li>
        <?php endif; ?>
        <li><a class="nav-link logout-link" href="../logout.php"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
