<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/analyzer.php';
$uid = $_SESSION['user_id'];
$uname = $_SESSION['user_name'];
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM resumes WHERE user_id='$uid'"))['t'];
$best = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(score) t FROM resumes WHERE user_id='$uid'"))['t'] ?? 0;
$avg = round(mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(score) t FROM resumes WHERE user_id='$uid'"))['t'] ?? 0);
$mis = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) t FROM mistake_roster WHERE user_id='$uid'"))['t'];
$recent = mysqli_query($conn, "SELECT * FROM resumes WHERE user_id='$uid' ORDER BY submitted_at DESC LIMIT 5");
$quotes = ['"The secret of getting ahead is getting started."', '"Opportunities don\'t happen. You create them."', '"Every resume tells a story — make yours compelling."', '"Your skills are your superpower. Keep building them."'];
$q = $quotes[array_rand($quotes)];
$cats = getJobCategories();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Dashboard - IntelliResume</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script>
    const t = localStorage.getItem("ir_theme") || "dark";
    document.documentElement.setAttribute("data-theme", t);
  </script>
  <script src="../assets/js/theme.js"></script>
</head>

<body>
  <nav class="navbar navbar-expand-lg" id="mainNav">
    <div class="container">
      <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" style="color:var(--text);"><i class="fas fa-bars"></i></button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto align-items-center gap-1">
          <li><a class="nav-link active" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
          <li><a class="nav-link" href="resume_form.php"><i class="fas fa-search me-1"></i>Analyze</a></li>
          <li><a class="nav-link" href="upload_resume.php"><i class="fas fa-upload me-1"></i>Upload</a></li>
          <li><a class="nav-link" href="create_resume.php"><i class="fas fa-file-alt me-1"></i>Create</a></li>
          <li><a class="nav-link" href="resume_tips.php"><i class="fas fa-lightbulb me-1"></i>Tips</a></li>
          <li><a class="nav-link" href="mistake_roster.php"><i class="fas fa-exclamation-triangle me-1"></i>Mistakes</a></li>
          <li><a class="nav-link" href="analytics.php"><i class="fas fa-chart-bar me-1"></i>Analytics</a></li>
          <li><a class="nav-link" href="../logout.php" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="section-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <h4><i class="fas fa-home me-2" style="color:var(--primary);"></i>Welcome, <?= htmlspecialchars($uname) ?>!</h4>
        <p style="color:var(--text-muted);font-size:0.88rem;margin:0;">Your resume intelligence overview — IntelliResume</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="resume_form.php" class="btn btn-primary btn-sm"><i class="fas fa-search me-1"></i>Analyze Resume</a>
        <a href="upload_resume.php" class="btn btn-outline-light btn-sm"><i class="fas fa-upload me-1"></i>Upload Resume</a>
      </div>
    </div>
  </div>

  <div class="container py-4">

    <!-- Quote Banner -->
    <div class="quote-banner mb-4">
      <i class="fas fa-quote-left me-2" style="color:var(--primary);opacity:0.6;"></i>
      <span style="font-size:0.9rem;font-style:italic;"><?= $q ?></span>
    </div>

    <!-- KPI Stats -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-number" style="color:var(--primary);"><?= $total ?></div>
              <div style="color:var(--text-muted);font-size:0.8rem;margin-top:4px;">Total Resumes</div>
            </div>
            <div style="width:42px;height:42px;background:rgba(14,165,233,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-file-alt" style="color:var(--primary);"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card green">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-number" style="color:#10b981;"><?= $best ?><small style="font-size:1rem;">/100</small></div>
              <div style="color:var(--text-muted);font-size:0.8rem;margin-top:4px;">Best Score</div>
            </div>
            <div style="width:42px;height:42px;background:rgba(16,185,129,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-trophy" style="color:#10b981;"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card orange">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-number" style="color:#f59e0b;"><?= $avg ?><small style="font-size:1rem;">/100</small></div>
              <div style="color:var(--text-muted);font-size:0.8rem;margin-top:4px;">Average Score</div>
            </div>
            <div style="width:42px;height:42px;background:rgba(245,158,11,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-star" style="color:#f59e0b;"></i></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="stat-card red">
          <div class="d-flex justify-content-between align-items-start">
            <div>
              <div class="stat-number" style="color:#ef4444;"><?= $mis ?></div>
              <div style="color:var(--text-muted);font-size:0.8rem;margin-top:4px;">Mistakes Found</div>
            </div>
            <div style="width:42px;height:42px;background:rgba(239,68,68,0.15);border-radius:12px;display:flex;align-items:center;justify-content:center;"><i class="fas fa-exclamation-triangle" style="color:#ef4444;"></i></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Actions — ALL features -->
    <h6 style="color:var(--text);font-weight:700;margin-bottom:16px;"><i class="fas fa-bolt me-2" style="color:#f59e0b;"></i>Quick Actions</h6>
    <div class="row g-3 mb-4">
      <?php $actions = [
        ['resume_form.php', 'fas fa-search', 'rgba(14,165,233,0.15)', 'var(--primary)', 'Analyze Resume', 'ATS score + job category'],
        ['upload_resume.php', 'fas fa-upload', 'rgba(14,165,233,0.15)', '#0ea5e9', 'Upload Resume', 'PDF / DOCX analysis'],
        ['create_resume.php', 'fas fa-file-alt', 'rgba(16,185,129,0.15)', '#10b981', 'Create Resume', '4 templates + PDF download'],
        ['analytics.php', 'fas fa-chart-bar', 'rgba(245,158,11,0.15)', '#f59e0b', 'Analytics', 'ECharts + DataTables'],
        ['resume_tips.php', 'fas fa-lightbulb', 'rgba(6,182,212,0.15)', '#8b5cf6', 'Resume Tips', 'Tips by job category'],
        ['mistake_roster.php', 'fas fa-exclamation-triangle', 'rgba(239,68,68,0.15)', '#ef4444', 'Mistake Roster', 'All detected mistakes'],
        ['resume_history.php', 'fas fa-history', 'rgba(20,184,166,0.15)', '#14b8a6', 'Resume History', 'All past analyses'],
      ];
      foreach ($actions as $a): ?>
        <div class="col-6 col-md-3">
          <a href="<?= $a[0] ?>" style="text-decoration:none;">
            <div class="glass-card p-3 text-center h-100">
              <div style="width:48px;height:48px;background:<?= $a[2] ?>;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;"><i class="<?= $a[1] ?>" style="color:<?= $a[3] ?>;font-size:1.1rem;"></i></div>
              <h6 style="color:var(--text);font-weight:700;font-size:0.88rem;margin-bottom:4px;"><?= $a[4] ?></h6>
              <p style="color:var(--text-muted);font-size:0.76rem;margin:0;"><?= $a[5] ?></p>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Job Categories -->
    <h6 style="color:var(--text);font-weight:700;margin-bottom:16px;"><i class="fas fa-briefcase me-2" style="color:var(--primary);"></i>Analyze By Job Category</h6>
    <div class="row g-3 mb-4">
      <?php foreach ($cats as $name => $info): ?>
        <div class="col-6 col-md-3">
          <a href="resume_form.php" style="text-decoration:none;">
            <div class="glass-card p-3 text-center h-100">
              <i class="<?= $info['icon'] ?>" style="color:<?= $info['color'] ?>;font-size:1.4rem;margin-bottom:8px;display:block;"></i>
              <div style="font-size:0.82rem;font-weight:600;color:var(--text);"><?= $name ?></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <!-- Recent Resumes -->
    <div class="glass-card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 style="color:var(--text);font-weight:700;margin:0;"><i class="fas fa-history me-2" style="color:var(--primary);"></i>Recent Resumes</h6>
        <a href="resume_history.php" style="color:var(--primary);font-size:0.83rem;text-decoration:none;">View All →</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th>#</th>
              <th>Type</th>
              <th>Job Category</th>
              <th>Score</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php $i = 1;
            $f = false;
            while ($r = mysqli_fetch_assoc($recent)): $f = true;
              $s = $r['score'];
              $bc = $s >= 70 ? '#10b981' : ($s >= 40 ? '#f59e0b' : '#ef4444'); ?>
              <tr>
                <td style="color:var(--text-muted);"><?= $i++ ?></td>
                <td><span class="badge bg-primary"><?= ucfirst($r['input_type']) ?></span></td>
                <td style="color:var(--text-muted);font-size:0.83rem;"><?= getCategoryLabel($r['job_category'] ?? 'it') ?></td>
                <td><span style="color:<?= $bc ?>;font-weight:700;"><?= $s ?>/100</span></td>
                <td style="color:var(--text-muted);font-size:0.83rem;"><?= date('d M Y', strtotime($r['submitted_at'])) ?></td>
                <td><a href="resume_result.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-light" style="font-size:0.76rem;">View</a></td>
              </tr>
            <?php endwhile;
            if (!$f): ?>
              <tr>
                <td colspan="6" class="text-center py-4" style="color:var(--text-muted);">No resumes yet — <a href="resume_form.php" style="color:var(--primary);">Start your first analysis!</a></td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala — BCA VI Sem Mini Project</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.addEventListener('scroll', () => document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50));
  </script>
</body>

</html>