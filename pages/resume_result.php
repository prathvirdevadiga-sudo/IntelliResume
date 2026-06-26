<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/analyzer.php';
$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);
$resume = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM resumes WHERE id='$id' AND user_id='$user_id'"));
if (!$resume) {
  header("Location: dashboard.php");
  exit();
}
$data = json_decode($resume['resume_data'] ?? '{}', true) ?? [];
$score = $resume['score'];
$missing = json_decode($resume['missing_skills'] ?? '{}', true) ?? [];
$career_goals = json_decode($resume['career_goals'] ?? '[]', true) ?? [];
$category = $resume['job_category'] ?? 'it';
$catLabel = getCategoryLabel($category);
$cats = getJobCategories();
$catInfo = $cats[$category] ?? $cats['it'];
$suggestions = getSkillSuggestions($missing, $category);
$mistakes_q = mysqli_query($conn, "SELECT * FROM mistake_roster WHERE resume_id='$id' ORDER BY FIELD(severity,'high','medium','low')");
$skills_q = mysqli_query($conn, "SELECT * FROM skills WHERE resume_id='$id'");
$sc_color = $score >= 70 ? '#10b981' : ($score >= 40 ? '#f59e0b' : '#ef4444');
// Check mismatch from mistake_roster
$mismatch_q = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM mistake_roster WHERE resume_id='$id' AND section='Job Category Mismatch' LIMIT 1"));
$isMismatch = $mismatch_q ? true : false;
if ($isMismatch) $sc_color = '#ef4444'; // force red for mismatch
// Skill gap data for chart
$catKw = array_slice($catInfo['keywords'], 0, 8);
$userSkills = array_map('strtolower', array_map('trim', explode(',', $data['skills'] ?? '')));
$gapLabels = [];
$gapHas = [];
$gapMissing = [];
foreach ($catKw as $kw) {
  $gapLabels[] = $kw;
  $has = in_array(strtolower($kw), $userSkills) ? 1 : 0;
  $gapHas[] = $has;
  $gapMissing[] = $has ? 0 : 1;
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Analysis Result - IntelliResume</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/echarts@5.4.3/dist/echarts.min.js"></script>
  <script>
    const t = localStorage.getItem("ir_theme") || "dark";
    document.documentElement.setAttribute("data-theme", t);
  </script>
  <script src="../assets/js/theme.js"></script>
  <style>
    .score-donut {
      width: 160px;
      height: 160px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 16px;
    }

    .score-inner {
      width: 120px;
      height: 120px;
      background: var(--bg2);
      border-radius: 50%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    .missing-chip {
      padding: 6px 14px;
      border-radius: 10px;
      font-size: 0.8rem;
      font-weight: 600;
      display: inline-block;
      margin: 4px;
    }

    .career-chip {
      background: rgba(14, 165, 233, 0.12);
      border: 1px solid rgba(14, 165, 233, 0.25);
      color: var(--primary);
      padding: 8px 18px;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 600;
      display: inline-block;
      margin: 4px;
    }

    .sug-card {
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 12px;
      padding: 14px;
      display: flex;
      align-items: center;
      gap: 14px;
      transition: all 0.2s;
    }

    .sug-card:hover {
      border-color: var(--primary);
      transform: translateX(4px);
    }
  </style>
</head>

<body>
  <nav class="navbar navbar-expand-lg" id="mainNav">
    <div class="container">
      <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
      <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto gap-1">
          <li><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
          <li><a class="nav-link" href="resume_form.php"><i class="fas fa-plus me-1"></i>New Analysis</a></li>
          <li><a class="nav-link" href="analytics.php"><i class="fas fa-chart-bar me-1"></i>Analytics</a></li>
          <li><a class="nav-link" href="../logout.php" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <div class="section-header">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <h4><i class="fas fa-chart-pie me-2" style="color:var(--primary);"></i>ATS Analysis Result</h4>
        <p class="mb-0">Category: <strong style="color:<?= $catInfo['color'] ?>;"><i class="<?= $catInfo['icon'] ?> me-1"></i><?= $catLabel ?></strong> &nbsp;·&nbsp; <?= date('d M Y, h:i A', strtotime($resume['submitted_at'])) ?></p>
      </div>
    </div>
  </div>
  <div class="container py-4">
    <div class="row g-4 mb-4">
      <!-- Score -->
      <div class="col-md-4">
        <div class="glass-card p-4 text-center h-100">
          <div class="score-donut" style="background:conic-gradient(<?= $sc_color ?> <?= $score ?>%,rgba(128,128,128,0.15) <?= $score ?>%);box-shadow:0 0 40px <?= $sc_color ?>33;">
            <div class="score-inner">
              <span style="font-size:2.2rem;font-weight:800;color:<?= $sc_color ?>;"><?= $score ?></span>
              <span style="font-size:0.72rem;color:var(--text-muted);">/ 100</span>
            </div>
          </div>
          <h5 style="color:var(--text);font-weight:700;">ATS Score</h5>
          <?php if ($isMismatch): ?>
            <span class="badge fs-6 px-3 py-2" style="background:#ef4444;color:#fff;">❌ Wrong Category!</span>
          <?php elseif ($score >= 70): ?><span class="badge bg-success fs-6 px-3 py-2">🎉 Excellent!</span>
          <?php elseif ($score >= 40): ?><span class="badge bg-warning fs-6 px-3 py-2">⚠️ Needs Work</span>
          <?php else: ?><span class="badge bg-danger fs-6 px-3 py-2">❌ Revamp Needed</span><?php endif; ?>

          <?php if ($isMismatch): ?>
            <div style="margin-top:14px;background:rgba(239,68,68,0.12);border:2px solid rgba(239,68,68,0.4);border-radius:14px;padding:16px;text-align:left;">
              <div style="color:#ef4444;font-weight:800;font-size:0.9rem;margin-bottom:6px;"><i class="fas fa-exclamation-triangle me-2"></i>Resume Category Mismatch Detected!</div>
              <div style="color:var(--text-muted);font-size:0.82rem;line-height:1.6;"><?= $mismatch_q['mistake'] ?? '' ?></div>
              <div style="margin-top:10px;color:#ef4444;font-size:0.78rem;font-weight:700;">Your score has been capped at <?= $score ?>/100 due to category mismatch.</div>
            </div>
          <?php endif; ?>
          <div class="d-grid gap-2 mt-3">
            <a href="create_resume.php?prefill=<?= $id ?>" class="btn btn-success"><i class="fas fa-file-pdf me-2"></i>Create & Download Resume</a>
            <a href="resume_form.php" class="btn btn-outline-light"><i class="fas fa-redo me-2"></i>Re-analyze</a>
            <a href="analytics.php" class="btn btn-outline-light"><i class="fas fa-chart-bar me-2"></i>View Analytics</a>
          </div>
        </div>
      </div>
      <!-- Breakdown -->
      <div class="col-md-8">
        <div class="glass-card p-4 mb-4">
          <h6 style="color:var(--text);font-weight:700;margin-bottom:20px;"><i class="fas fa-chart-bar me-2" style="color:var(--primary);"></i>Score Breakdown by Section</h6>
          <?php
          $sections = ['Personal Info' => 10, 'Education' => 15, 'Skills' => 25, 'Experience' => 20, 'Projects' => 15, 'Certifications' => 10, 'Extracurriculars' => 5];
          $colors = ['var(--primary)', '#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444', '#14b8a6'];
          $ci = 0;
          foreach ($sections as $sec => $max):
            if ($sec == 'Skills') $has = count(array_filter(explode(',', $data['skills'] ?? ''))) >= 5;
            elseif ($sec == 'Personal Info') $has = !empty($data['name']) && !empty($data['email']) && !empty($data['phone']);
            else $has = !empty($data[strtolower(str_replace(' ', '_', $sec))]);
            $pts = $has ? $max : 0;
            $pct = ($pts / $max) * 100;
            $c = $colors[$ci++ % 7];
          ?>
            <div class="mb-3">
              <div class="d-flex justify-content-between mb-1">
                <span style="color:var(--text);font-size:0.88rem;"><?= $sec ?></span>
                <span style="color:<?= $has ? $c : '#ef4444' ?>;font-size:0.85rem;font-weight:700;"><?= $pts ?>/<?= $max ?> pts</span>
              </div>
              <div class="progress">
                <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $has ? $c : 'rgba(239,68,68,0.6)' ?>;"></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <!-- Detected Skills -->
        <div class="glass-card p-4">
          <h6 style="color:var(--text);font-weight:700;margin-bottom:14px;"><i class="fas fa-tools me-2" style="color:#10b981;"></i>Skills Detected</h6>
          <?php $hs = false;
          while ($sk = mysqli_fetch_assoc($skills_q)): $hs = true;
            $bc = $sk['skill_score'] >= 20 ? '#10b981' : ($sk['skill_score'] >= 10 ? '#f59e0b' : 'var(--primary)'); ?>
            <span style="background:<?= $bc ?>18;border:1px solid <?= $bc ?>44;color:<?= $bc ?>;padding:5px 12px;border-radius:20px;font-size:0.82rem;font-weight:600;display:inline-block;margin:3px;"><?= htmlspecialchars($sk['skill_name']) ?> (<?= $sk['skill_score'] ?>pts)</span>
          <?php endwhile;
          if (!$hs): ?><p style="color:var(--text-muted);">No skills detected.</p><?php endif; ?>
        </div>
      </div>
    </div>

    <!-- Career Goals -->
    <?php if (!empty($career_goals)): ?>
      <div class="glass-card p-4 mb-4">
        <h6 style="color:var(--text);font-weight:700;margin-bottom:16px;"><i class="fas fa-bullseye me-2" style="color:var(--accent);"></i>Career Goal Suggestions for <span style="color:<?= $catInfo['color'] ?>"><?= $category ?></span></h6>
        <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:14px;">Based on your ATS score of <strong style="color:<?= $sc_color ?>;"><?= $score ?>/100</strong>, here are the best matching roles for you:</p>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($career_goals as $goal): ?>
            <span class="career-chip"><i class="fas fa-arrow-right me-1" style="color:var(--accent);"></i><?= htmlspecialchars($goal) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Missing Skills + Suggestions -->
    <?php if (!empty($missing['required']) || !empty($missing['recommended'])): ?>
      <div class="glass-card p-4 mb-4">
        <h6 style="color:var(--text);font-weight:700;margin-bottom:16px;"><i class="fas fa-exclamation-circle me-2" style="color:#f59e0b;"></i>Missing Skills for <span style="color:<?= $catInfo['color'] ?>"><?= $category ?></span></h6>
        <?php if (!empty($missing['required'])): ?>
          <div class="mb-3">
            <div style="font-size:0.82rem;font-weight:700;color:#ef4444;margin-bottom:8px;"><i class="fas fa-times-circle me-1"></i>Required Skills You Are Missing:</div>
            <?php foreach ($missing['required'] as $s): ?>
              <span class="missing-chip" style="background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.3);color:#ef4444;"><i class="fas fa-times me-1"></i><?= htmlspecialchars($s) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($missing['recommended'])): ?>
          <div class="mb-4">
            <div style="font-size:0.82rem;font-weight:700;color:#f59e0b;margin-bottom:8px;"><i class="fas fa-plus-circle me-1"></i>Recommended Skills to Add:</div>
            <?php foreach ($missing['recommended'] as $s): ?>
              <span class="missing-chip" style="background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.3);color:#f59e0b;"><i class="fas fa-plus me-1"></i><?= htmlspecialchars($s) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <!-- Suggestions -->
        <h6 style="color:var(--text);font-weight:700;margin-bottom:12px;"><i class="fas fa-lightbulb me-2" style="color:#10b981;"></i>Where to Learn These Skills:</h6>
        <div class="row g-3">
          <?php foreach ($suggestions as $sg): $pc = $sg['priority'] == 'High' ? '#ef4444' : '#f59e0b'; ?>
            <div class="col-md-6">
              <div class="sug-card">
                <div style="width:40px;height:40px;background:<?= $pc ?>18;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <i class="fas fa-book" style="color:<?= $pc ?>;"></i>
                </div>
                <div>
                  <div style="font-weight:700;color:var(--text);font-size:0.9rem;"><?= htmlspecialchars($sg['skill']) ?></div>
                  <div style="font-size:0.78rem;color:var(--text-muted);"><?= $sg['reason'] ?></div>
                  <div style="font-size:0.78rem;margin-top:2px;"><i class="fas fa-graduation-cap me-1" style="color:var(--primary);"></i><strong style="color:var(--primary);"><?= $sg['platform'] ?></strong> &nbsp;<span class="badge" style="background:<?= $pc ?>18;color:<?= $pc ?>;border:1px solid <?= $pc ?>33;font-size:0.7rem;"><?= $sg['priority'] ?> Priority</span></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <!-- Skill Gap Chart -->
    <div class="glass-card p-4 mb-4">
      <h6 style="color:var(--text);font-weight:700;margin-bottom:4px;"><i class="fas fa-chart-bar me-2" style="color:#0ea5e9;"></i>Skill Gap Analysis — <?= $catLabel ?></h6>
      <p style="color:var(--text-muted);font-size:0.82rem;margin-bottom:14px;">Green = You have it &nbsp;·&nbsp; Red = Missing from your resume</p>
      <div id="skillGapChart" style="height:280px;"></div>
    </div>

    <!-- Mistakes -->
    <div class="glass-card p-4">
      <h6 style="color:var(--text);font-weight:700;margin-bottom:20px;"><i class="fas fa-exclamation-triangle me-2" style="color:#ef4444;"></i>Mistakes & Recommendations</h6>
      <?php $hm = false;
      while ($m = mysqli_fetch_assoc($mistakes_q)): $hm = true;
        $c = $m['severity'] == 'high' ? 'danger' : ($m['severity'] == 'medium' ? 'warning' : 'secondary');
        $bc2 = $m['severity'] == 'high' ? '#ef4444' : ($m['severity'] == 'medium' ? '#f59e0b' : '#64748b');
        $icon = $m['severity'] == 'high' ? 'times-circle' : ($m['severity'] == 'medium' ? 'exclamation-circle' : 'info-circle'); ?>
        <div class="alert alert-<?= $c ?> d-flex align-items-start gap-3 mb-2">
          <i class="fas fa-<?= $icon ?> mt-1"></i>
          <div class="flex-grow-1"><strong><?= htmlspecialchars($m['section']) ?></strong> — <?= htmlspecialchars($m['mistake']) ?></div>
          <span class="badge bg-<?= $c ?> flex-shrink-0"><?= ucfirst($m['severity']) ?></span>
        </div>
      <?php endwhile;
      if (!$hm): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>No major mistakes! Great resume!</div>
      <?php endif; ?>
    </div>
  </div>
  <footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    window.addEventListener('scroll', () => document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 50));
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const axisClr = isDark ? 'rgba(255,255,255,0.4)' : 'rgba(30,41,59,0.5)';
    const lblClr = isDark ? 'rgba(255,255,255,0.6)' : 'rgba(30,41,59,0.7)';
    const gc = echarts.init(document.getElementById('skillGapChart'));
    gc.setOption({
      tooltip: {
        trigger: 'axis',
        backgroundColor: isDark ? '#1e2433' : '#fff',
        borderColor: 'rgba(14,165,233,0.3)',
        textStyle: {
          color: isDark ? '#fff' : '#1e293b'
        }
      },
      legend: {
        data: ['You Have', 'Missing'],
        bottom: 0,
        textStyle: {
          color: lblClr
        }
      },
      grid: {
        left: 40,
        right: 20,
        top: 20,
        bottom: 50
      },
      xAxis: {
        type: 'category',
        data: <?= json_encode($gapLabels) ?>,
        axisLabel: {
          color: lblClr,
          fontSize: 10,
          rotate: 15
        },
        axisLine: {
          lineStyle: {
            color: axisClr
          }
        },
        splitLine: {
          show: false
        }
      },
      yAxis: {
        type: 'value',
        max: 1,
        axisLabel: {
          show: false
        },
        splitLine: {
          lineStyle: {
            color: 'rgba(128,128,128,0.08)'
          }
        }
      },
      series: [{
          name: 'You Have',
          type: 'bar',
          stack: 'gap',
          data: <?= json_encode($gapHas) ?>,
          itemStyle: {
            color: '#10b981',
            borderRadius: [4, 4, 0, 0]
          },
          barMaxWidth: 40
        },
        {
          name: 'Missing',
          type: 'bar',
          stack: 'gap',
          data: <?= json_encode($gapMissing) ?>,
          itemStyle: {
            color: 'rgba(239,68,68,0.5)',
            borderRadius: [4, 4, 0, 0]
          },
          barMaxWidth: 40
        }
      ]
    });
    window.addEventListener('resize', () => gc.resize());
  </script>
</body>

</html>