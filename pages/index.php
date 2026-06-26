<?php include '../includes/db.php';
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM resumes"))['t'] ?? 0;
$users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM users"))['t'] ?? 0;
$avg = round(mysqli_fetch_assoc(mysqli_query($conn, "SELECT AVG(score) as t FROM resumes"))['t'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>IntelliResume — ATS Resume Analysis & Builder</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <style>
    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      padding: 100px 0 60px;
      position: relative;
      overflow: hidden;
    }

    [data-theme="dark"] .hero {
      background: radial-gradient(ellipse at 15% 50%, rgba(14, 165, 233, 0.12) 0%, transparent 55%), radial-gradient(ellipse at 85% 20%, rgba(6, 182, 212, 0.08) 0%, transparent 55%), #040d1a;
    }

    [data-theme="light"] .hero {
      background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 60%, #bae6fd 100%);
    }

    #heroCanvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 0;
      pointer-events: none;
    }

    .reveal-on-scroll {
      opacity: 0;
      transform: translateY(28px);
      transition: opacity 0.65s ease, transform 0.65s ease;
    }

    .reveal-on-scroll.revealed {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-delay-1 {
      transition-delay: 0.1s;
    }

    .reveal-delay-2 {
      transition-delay: 0.2s;
    }

    .reveal-delay-3 {
      transition-delay: 0.3s;
    }

    .reveal-delay-4 {
      transition-delay: 0.4s;
    }

    .hero-badge {
      display: flex;
      align-items: center;
      gap: 8px;
      background: rgba(14, 165, 233, 0.1);
      border: 1px solid rgba(14, 165, 233, 0.25);
      color: var(--primary);
      padding: 8px 20px;
      border-radius: 50px;
      font-size: 0.82rem;
      font-weight: 600;
      margin-bottom: 28px;
    }

    .hero-badge .dot {
      width: 7px;
      height: 7px;
      background: #10b981;
      border-radius: 50%;
      animation: blink 1.5s infinite;
    }

    @keyframes blink {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0.3;
      }
    }

    .hero h1 {
      font-size: 3.6rem;
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 24px;
      color: var(--text);
    }

    [data-theme="light"] .hero h1 {
      color: #0c2340;
    }

    .grad {
      background: linear-gradient(135deg, #0ea5e9, #06b6d4, #38bdf8);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero-sub {
      color: var(--text-muted);
      font-size: 1.05rem;
      line-height: 1.8;
      margin-bottom: 36px;
      max-width: 520px;
    }

    [data-theme="light"] .hero-sub {
      color: #0369a1;
    }

    .hero-btns {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
    }

    .btn-hero-primary {
      background: linear-gradient(135deg, #0ea5e9, #0284c7);
      color: #fff;
      border: none;
      border-radius: 14px;
      padding: 14px 32px;
      font-weight: 700;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.25s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-hero-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 30px rgba(14, 165, 233, 0.4);
      color: #fff;
    }

    .btn-hero-outline {
      background: transparent;
      color: var(--text);
      border: 2px solid var(--card-border);
      border-radius: 14px;
      padding: 14px 32px;
      font-weight: 600;
      font-size: 0.95rem;
      cursor: pointer;
      transition: all 0.25s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-hero-outline:hover {
      border-color: var(--primary);
      color: var(--primary);
    }

    [data-theme="light"] .btn-hero-outline {
      color: #0c2340;
      border-color: #bae6fd;
    }

    /* ── SCORE CARD ── */
    .score-card {
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 28px;
      position: relative;
      overflow: hidden;
    }

    [data-theme="light"] .score-card {
      background: #fff;
      border-color: #bae6fd;
    }

    .score-circle {
      width: 110px;
      height: 110px;
      border-radius: 50%;
      background: conic-gradient(#0ea5e9 0% 92%, rgba(14, 165, 233, 0.1) 92% 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      margin: 0 auto 16px;
    }

    .score-inner {
      width: 86px;
      height: 86px;
      border-radius: 50%;
      background: var(--bg2);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
    }

    [data-theme="light"] .score-inner {
      background: #f0f9ff;
    }

    .score-num {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.6rem;
      font-weight: 800;
      color: #0ea5e9;
      line-height: 1;
    }

    .score-max {
      font-size: 0.68rem;
      color: var(--text-muted);
    }

    .skill-chip-hero {
      background: rgba(14, 165, 233, 0.1);
      border: 1px solid rgba(14, 165, 233, 0.2);
      color: #0ea5e9;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.75rem;
      font-weight: 600;
      display: inline-block;
      margin: 3px;
    }

    [data-theme="light"] .skill-chip-hero {
      background: rgba(14, 165, 233, 0.08);
      color: #0284c7;
    }

    /* ── FLOATING CARDS ── */
    .float-card {
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 14px;
      padding: 14px 18px;
      backdrop-filter: blur(12px);
      box-shadow: var(--shadow);
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    [data-theme="light"] .float-card {
      background: #fff;
      border-color: #bae6fd;
    }

    .float-card span {
      font-size: 0.82rem;
      color: var(--text);
      font-weight: 600;
    }

    [data-theme="light"] .float-card span {
      color: #0c2340;
    }

    /* ── STATS ── */
    .stats-row {
      padding: 50px 0;
      border-top: 1px solid var(--card-border);
      border-bottom: 1px solid var(--card-border);
    }

    [data-theme="dark"] .stats-row {
      background: rgba(14, 165, 233, 0.03);
    }

    [data-theme="light"] .stats-row {
      background: rgba(14, 165, 233, 0.04);
    }

    .stat-num {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 2.6rem;
      font-weight: 800;
      background: linear-gradient(135deg, #0ea5e9, #06b6d4);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .stat-label {
      color: var(--text-muted);
      font-size: 0.88rem;
      margin-top: 4px;
    }

    [data-theme="light"] .stat-label {
      color: #0369a1;
    }

    /* ── FEATURES ── */
    .sec-title {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--text);
      margin-bottom: 12px;
    }

    [data-theme="light"] .sec-title {
      color: #0c2340;
    }

    .sec-sub {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 48px;
    }

    [data-theme="light"] .sec-sub {
      color: #0369a1;
    }

    .feat {
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 32px 26px;
      height: 100%;
      transition: all 0.3s;
      position: relative;
      overflow: hidden;
    }

    [data-theme="light"] .feat {
      background: #fff;
      border-color: #bae6fd;
    }

    .feat::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, #0ea5e9, #06b6d4);
      transform: scaleX(0);
      transition: 0.3s;
    }

    .feat:hover::after {
      transform: scaleX(1);
    }

    .feat:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(14, 165, 233, 0.15);
    }

    .feat-icon {
      width: 56px;
      height: 56px;
      border-radius: 16px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.4rem;
      margin-bottom: 20px;
    }

    .feat h5 {
      color: var(--text);
      font-weight: 700;
      margin-bottom: 10px;
    }

    [data-theme="light"] .feat h5 {
      color: #0c2340;
    }

    .feat p {
      color: var(--text-muted);
      font-size: 0.9rem;
      line-height: 1.7;
      margin: 0;
    }

    [data-theme="light"] .feat p {
      color: #0369a1;
    }

    /* ── HOW IT WORKS ── */
    .step {
      display: flex;
      gap: 20px;
      align-items: flex-start;
      margin-bottom: 36px;
    }

    .step-num {
      min-width: 48px;
      height: 48px;
      border-radius: 14px;
      background: linear-gradient(135deg, #0ea5e9, #0284c7);
      color: #fff;
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.1rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .step-title {
      color: var(--text);
      font-weight: 700;
      margin-bottom: 6px;
      font-size: 1rem;
    }

    [data-theme="light"] .step-title {
      color: #0c2340;
    }

    .step-desc {
      color: var(--text-muted);
      font-size: 0.88rem;
      line-height: 1.7;
      margin: 0;
    }

    [data-theme="light"] .step-desc {
      color: #0369a1;
    }

    /* ── JOB CATEGORIES ── */
    .cat-chip {
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 50px;
      padding: 10px 22px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--text);
      transition: all 0.25s;
      cursor: default;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    [data-theme="light"] .cat-chip {
      background: #fff;
      border-color: #bae6fd;
      color: #0c2340;
    }

    .cat-chip:hover {
      background: rgba(14, 165, 233, 0.1);
      border-color: var(--primary);
      color: var(--primary);
    }

    /* ── CTA SECTION ── */
    [data-theme="dark"] .cta-section {
      background: linear-gradient(135deg, rgba(14, 165, 233, 0.12), rgba(6, 182, 212, 0.06));
    }

    [data-theme="light"] .cta-section {
      background: linear-gradient(135deg, #e0f2fe, #bae6fd);
    }

    .cta-section {
      border-radius: 24px;
      padding: 60px 40px;
      text-align: center;
      border: 1px solid var(--card-border);
    }

    .cta-section h2 {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--text);
      margin-bottom: 14px;
    }

    [data-theme="light"] .cta-section h2 {
      color: #0c2340;
    }

    .cta-section p {
      color: var(--text-muted);
      font-size: 1rem;
      margin-bottom: 32px;
    }

    [data-theme="light"] .cta-section p {
      color: #0369a1;
    }

    /* ── PARTICLES ── */
    .particle {
      position: absolute;
      width: 3px;
      height: 3px;
      border-radius: 50%;
      background: var(--primary);
      animation: pfloat 8s infinite;
      opacity: 0.2;
    }

    @keyframes pfloat {

      0%,
      100% {
        transform: translateY(0) rotate(0);
      }

      50% {
        transform: translateY(-40px) rotate(180deg);
      }
    }

    @media(max-width:768px) {
      .hero h1 {
        font-size: 2.2rem;
      }

      .hero-btns {
        flex-direction: column;
      }

      .cta-section {
        padding: 40px 20px;
      }
    }

    @keyframes blink-cur {

      0%,
      100% {
        opacity: 1;
      }

      50% {
        opacity: 0;
      }
    }

    /* ── ANIMATIONS ── */
    .animate-fade-up {
      animation: fadeUp 0.8s cubic-bezier(0.34, 1.26, 0.64, 1) both;
    }

    .animate-fade-right {
      animation: fadeRight 0.8s cubic-bezier(0.34, 1.26, 0.64, 1) both;
    }

    .animate-fade-in {
      animation: fadeIn 0.7s ease both;
    }

    .delay-1 {
      animation-delay: 0.15s;
    }

    .delay-2 {
      animation-delay: 0.3s;
    }

    .delay-3 {
      animation-delay: 0.45s;
    }

    .delay-4 {
      animation-delay: 0.6s;
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(40px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeRight {
      from {
        opacity: 0;
        transform: translateX(40px);
      }

      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
      }

      to {
        opacity: 1;
      }
    }

    /* Scroll reveal */
    .reveal {
      opacity: 0;
      transform: translateY(30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-left {
      opacity: 0;
      transform: translateX(-30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal-left.visible {
      opacity: 1;
      transform: translateX(0);
    }

    .reveal-right {
      opacity: 0;
      transform: translateX(30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }

    .reveal-right.visible {
      opacity: 1;
      transform: translateX(0);
    }

    /* Typing cursor on hero */
    .typing-cursor::after {
      content: '|';
      animation: blink-cursor 0.8s step-end infinite;
      color: var(--primary);
    }

    @keyframes blink-cursor {
      50% {
        opacity: 0;
      }
    }

    /* Counter animation */
    .count-num {
      display: inline-block;
      transition: all 0.3s;
    }

    /* Floating score card animation */
    .score-card {
      animation: cardFloat 4s ease-in-out infinite;
    }

    @keyframes cardFloat {

      0%,
      100% {
        transform: translateY(0);
      }

      50% {
        transform: translateY(-8px);
      }
    }

    .float-card:first-child {
      animation: floatL 3s ease-in-out infinite;
    }

    .float-card:last-child {
      animation: floatR 3.5s ease-in-out infinite;
    }

    @keyframes floatL {

      0%,
      100% {
        transform: translateY(0) rotate(-2deg);
      }

      50% {
        transform: translateY(-6px) rotate(0deg);
      }
    }

    @keyframes floatR {

      0%,
      100% {
        transform: translateY(0) rotate(2deg);
      }

      50% {
        transform: translateY(-8px) rotate(0deg);
      }
    }

    /* Pulse on dots */
    .live-dot {
      animation: livePulse 2s ease-in-out infinite !important;
    }

    @keyframes livePulse {

      0%,
      100% {
        box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.5);
      }

      50% {
        box-shadow: 0 0 0 6px rgba(16, 185, 129, 0);
      }
    }

    /* Feature card hover */
    .feat {
      transition: all 0.35s cubic-bezier(0.34, 1.26, 0.64, 1) !important;
    }

    .feat:hover {
      transform: translateY(-8px) scale(1.01) !important;
    }

    /* Shimmer on stat numbers */
    .stat-num {
      position: relative;
      overflow: hidden;
    }

    .stat-num::after {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 60%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.15), transparent);
      animation: shimmer 3s ease-in-out infinite;
    }

    @keyframes shimmer {
      0% {
        left: -100%;
      }

      100% {
        left: 200%;
      }
    }

    /* Moving gradient border on CTA */
    .cta-section {
      position: relative;
    }

    .cta-section::before {
      content: '';
      position: absolute;
      inset: -1px;
      border-radius: 25px;
      background: linear-gradient(90deg, #0ea5e9, #06b6d4, #0284c7, #0ea5e9);
      background-size: 300%;
      animation: borderMove 4s linear infinite;
      z-index: -1;
    }

    @keyframes borderMove {
      from {
        background-position: 0%;
      }

      to {
        background-position: 300%;
      }
    }
  </style>
  <script>
    const t = localStorage.getItem("ir_theme") || "dark";
    document.documentElement.setAttribute("data-theme", t);
  </script>
</head>

<body>

  <?php include '../includes/navbar.php'; ?>

  <!-- ══ HERO ══════════════════════════════════════════════ -->
  <section class="hero">
    <canvas id="heroCanvas"></canvas>
    <!-- Particles -->
    <?php for ($i = 0; $i < 18; $i++): $l = rand(5, 95);
      $d = rand(0, 6);
      $dur = rand(5, 10); ?>
      <div class="particle" style="left:<?= $l ?>%;top:<?= rand(10, 80) ?>%;animation-delay:<?= $d ?>s;animation-duration:<?= $dur ?>s;"></div>
    <?php endfor; ?>

    <div class="container position-relative" style="z-index:2;">
      <div class="row align-items-center g-5">
        <div class="col-lg-6 animate-fade-up">
          <div class="hero-badge">
            <div class="dot"></div>
            ATS-Powered Resume Intelligence
          </div>
          <h1>Build a <span class="grad">Smarter</span> Resume &amp; Land Your <span class="grad" id="typed-word" style="display:inline-block;min-width:300px;">Dream Job</span><span id="cursor" style="color:#0ea5e9;animation:blink-cur 0.8s infinite;">|</span></h1>
          <p class="hero-sub">
            Our AI-powered ATS engine analyzes your resume across 7 sections, detects skill gaps,
            suggests career goals and helps you build a job-winning resume — all for free.
          </p>
          <div class="hero-btns">
            <a href="register.php" class="btn-hero-primary"><i class="fas fa-rocket"></i>Get Started Free</a>
            <a href="login.php" class="btn-hero-outline"><i class="fas fa-sign-in-alt"></i>Sign In</a>
          </div>
          <div class="mt-4 d-flex align-items-center gap-3 flex-wrap">
            <span style="color:var(--text-muted);font-size:0.82rem;"><i class="fas fa-check-circle me-1" style="color:#10b981;"></i>Free Forever</span>
            <span style="color:var(--text-muted);font-size:0.82rem;"><i class="fas fa-check-circle me-1" style="color:#10b981;"></i>ATS Optimized</span>
            <span style="color:var(--text-muted);font-size:0.82rem;"><i class="fas fa-check-circle me-1" style="color:#10b981;"></i>PDF Download</span>
            <span style="color:var(--text-muted);font-size:0.82rem;"><i class="fas fa-check-circle me-1" style="color:#10b981;"></i>ECharts Analytics</span>
          </div>
        </div>

        <div class="col-lg-6 animate-fade-right delay-2">
          <div class="position-relative">
            <!-- Main Score Card -->
            <div class="score-card text-center mb-3">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                <div style="font-size:0.82rem;font-weight:700;color:var(--primary);">
                  <i class="fas fa-chart-bar me-1"></i>ATS Analysis Result
                </div>
                <span style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#10b981;padding:3px 10px;border-radius:20px;font-size:0.72rem;font-weight:600;">Excellent</span>
              </div>
              <div class="score-circle">
                <div class="score-inner">
                  <div class="score-num">92</div>
                  <div class="score-max">/100</div>
                </div>
              </div>
              <div style="color:var(--text);font-weight:700;margin-bottom:6px;">ATS Score</div>
              <div style="color:var(--text-muted);font-size:0.82rem;margin-bottom:16px;">Your resume is highly optimized!</div>
              <div>
                <span class="skill-chip-hero">PHP</span>
                <span class="skill-chip-hero">MySQL</span>
                <span class="skill-chip-hero">Python</span>
                <span class="skill-chip-hero">HTML</span>
                <span class="skill-chip-hero">CSS</span>
                <span class="skill-chip-hero">JavaScript</span>
              </div>
            </div>
            <!-- Float cards -->
            <div style="position:absolute;top:-18px;right:-20px;">
              <div class="float-card">
                <i class="fas fa-trophy" style="color:#f59e0b;"></i>
                <span>Best Score: 92/100</span>
              </div>
            </div>
            <div style="position:absolute;bottom:-14px;left:-16px;">
              <div class="float-card">
                <i class="fas fa-users" style="color:#10b981;"></i>
                <span><?= max($users, 10) ?> Students Using</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ STATS ══════════════════════════════════════════════ -->
  <section class="stats-row">
    <div class="container">
      <div class="row text-center g-4">
        <div class="col-6 col-md-3 reveal-on-scroll reveal-delay-1">
          <div class="stat-num" data-target="<?= max($total, 50) ?>" data-suffix="+"><?= max($total, 50) ?>+</div>
          <div class="stat-label">Resumes Analyzed</div>
        </div>
        <div class="col-6 col-md-3 reveal-on-scroll reveal-delay-2">
          <div class="stat-num" data-target="<?= max($users, 10) ?>" data-suffix="+"><?= max($users, 10) ?>+</div>
          <div class="stat-label">Students Registered</div>
        </div>
        <div class="col-6 col-md-3 reveal-on-scroll reveal-delay-3">
          <div class="stat-num" data-target="7">7</div>
          <div class="stat-label">Job Categories</div>
        </div>
        <div class="col-6 col-md-3 reveal-on-scroll reveal-delay-4">
          <div class="stat-num" data-target="<?= max($avg, 70) ?>" data-suffix="%"><?= max($avg, 70) ?>%</div>
          <div class="stat-label">Average ATS Score</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ FEATURES ══════════════════════════════════════════ -->
  <section class="py-5 mt-3">
    <div class="container">
      <div class="text-center">
        <div class="hero-badge mx-auto mb-20"> Everything You Need</div>
        <h2 class="sec-title">Powerful Features Built for Students</h2>
        <p class="sec-sub">From ATS analysis to resume building — we have everything covered</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(14,165,233,0.12);">
              <i class="fas fa-search" style="color:#0ea5e9;"></i>
            </div>
            <h5>ATS Resume Analyzer</h5>
            <p>Analyze your resume across 7 sections and get an ATS score out of 100 with detailed feedback on what to improve.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(16,185,129,0.12);">
              <i class="fas fa-exclamation-triangle" style="color:#10b981;"></i>
            </div>
            <h5>Missing Skills Detection</h5>
            <p>See exactly which required and recommended skills are missing from your resume based on your target job category.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(245,158,11,0.12);">
              <i class="fas fa-bullseye" style="color:#f59e0b;"></i>
            </div>
            <h5>Career Goal Suggestions</h5>
            <p>Based on your ATS score we suggest which job roles to apply for — senior roles, junior positions or internships.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(99,102,241,0.12);">
              <i class="fas fa-file-alt" style="color:#6366f1;"></i>
            </div>
            <h5>Resume Builder</h5>
            <p>Create a professional ATS-friendly resume using 4 templates — Modern, Classic, Minimal and Creative — with live preview.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(239,68,68,0.12);">
              <i class="fas fa-chart-bar" style="color:#ef4444;"></i>
            </div>
            <h5>Analytics Dashboard</h5>
            <p>Track your progress with 7 Apache ECharts interactive charts and 4 DataTables showing score history and skill analysis.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feat">
            <div class="feat-icon" style="background:rgba(6,182,212,0.12);">
              <i class="fas fa-upload" style="color:#06b6d4;"></i>
            </div>
            <h5>Upload Existing Resume</h5>
            <p>Already have a resume? Upload your PDF or DOCX file and get an instant ATS analysis with improvement suggestions.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ HOW IT WORKS ════════════════════════════════════════ -->
  <section class="py-5">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-5">
          <div class="hero-badge mb-3">Simple Process</div>
          <h2 class="sec-title">How IntelliResume Works</h2>
          <p class="sec-sub mb-4">Get your ATS score in under 2 minutes</p>
          <div class="step">
            <div class="step-num">1</div>
            <div>
              <div class="step-title">Register & Login</div>
              <p class="step-desc">Create your free account in 30 seconds — no credit card, no subscription needed.</p>
            </div>
          </div>
          <div class="step">
            <div class="step-num">2</div>
            <div>
              <div class="step-title">Fill Resume Details</div>
              <p class="step-desc">Enter your skills, education, experience and projects — or upload your existing PDF resume.</p>
            </div>
          </div>
          <div class="step">
            <div class="step-num">3</div>
            <div>
              <div class="step-title">Get Your ATS Score</div>
              <p class="step-desc">Our engine analyzes 7 sections and gives you a score out of 100 with detailed feedback instantly.</p>
            </div>
          </div>
          <div class="step">
            <div class="step-num">4</div>
            <div>
              <div class="step-title">Improve & Track Progress</div>
              <p class="step-desc">Fix the detected mistakes, resubmit and watch your score improve on the analytics dashboard.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="row g-3">
            <div class="col-6">
              <div class="feat text-center py-4">
                <i class="fas fa-tachometer-alt mb-3" style="font-size:2rem;color:#0ea5e9;"></i>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:800;color:#0ea5e9;">100</div>
                <div style="color:var(--text-muted);font-size:0.82rem;">Max ATS Score</div>
              </div>
            </div>
            <div class="col-6">
              <div class="feat text-center py-4">
                <i class="fas fa-layer-group mb-3" style="font-size:2rem;color:#10b981;"></i>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:800;color:#10b981;">7</div>
                <div style="color:var(--text-muted);font-size:0.82rem;">Sections Analyzed</div>
              </div>
            </div>
            <div class="col-6">
              <div class="feat text-center py-4">
                <i class="fas fa-key mb-3" style="font-size:2rem;color:#f59e0b;"></i>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:800;color:#f59e0b;">30+</div>
                <div style="color:var(--text-muted);font-size:0.82rem;">ATS Keywords</div>
              </div>
            </div>
            <div class="col-6">
              <div class="feat text-center py-4">
                <i class="fas fa-chart-line mb-3" style="font-size:2rem;color:#6366f1;"></i>
                <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:800;color:#6366f1;">7</div>
                <div style="color:var(--text-muted);font-size:0.82rem;">ECharts Visualizations</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ══ JOB CATEGORIES ═════════════════════════════════════ -->
  <section class="py-5">
    <div class="container text-center">
      <div class="hero-badge mx-auto mb-3">7 Job Categories</div>
      <h2 class="sec-title">Tailored for Your Career Path</h2>
      <p class="sec-sub">Each category has its own ATS keywords, required skills and career suggestions</p>
      <div class="d-flex flex-wrap justify-content-center gap-3">
        <div class="cat-chip"><span>💻</span> IT / Software</div>
        <div class="cat-chip"><span>🏥</span> Medical / Healthcare</div>
        <div class="cat-chip"><span>🎓</span> Teaching / Education</div>
        <div class="cat-chip"><span>💰</span> Finance / Accounting</div>
        <div class="cat-chip"><span>📣</span> Marketing / HR</div>
        <div class="cat-chip"><span>⚙️</span> Engineering</div>
        <div class="cat-chip"><span>🎨</span> Design / Creative</div>
      </div>
    </div>
  </section>

  <!-- ══ CTA ════════════════════════════════════════════════ -->
  <section class="py-5">
    <div class="container">
      <div class="cta-section">
        <div class="hero-badge mx-auto mb-4">Get Started Today</div>
        <h2>Ready to Land Your Dream Job?</h2>
        <p>Join students from Sri Bhuvanendra College using IntelliResume to build better resumes and get higher ATS scores.</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
          <a href="register.php" class="btn-hero-primary"><i class="fas fa-rocket"></i>Create Free Account</a>
          <a href="login.php" class="btn-hero-outline"><i class="fas fa-sign-in-alt"></i>Already have account?</a>
        </div>
      </div>
    </div>
  </section>

  <footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala — BCA VI Semester Mini Project</footer>
  <div class="theme-tooltip">Toggle Theme</div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/theme.js"></script>
  <script>
    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
        }
      });
    }, {
      threshold: 0.12
    });
    document.querySelectorAll('.reveal,.reveal-left,.reveal-right').forEach(el => observer.observe(el));

    // Add reveal classes to sections dynamically
    document.querySelectorAll('.feat').forEach((el, i) => {
      el.classList.add('reveal');
      el.style.transitionDelay = (i * 0.1) + 's';
    });
    document.querySelectorAll('.step').forEach((el, i) => {
      el.classList.add('reveal-left');
      el.style.transitionDelay = (i * 0.12) + 's';
    });
    document.querySelectorAll('.cat-chip').forEach((el, i) => {
      el.classList.add('reveal');
      el.style.transitionDelay = (i * 0.06) + 's';
    });

    // Counter animation for stats
    function animateCounter(el, target) {
      let current = 0;
      const inc = target / 60;
      const timer = setInterval(() => {
        current += inc;
        if (current >= target) {
          current = target;
          clearInterval(timer);
        }
        el.textContent = Math.floor(current) + (el.dataset.suffix || '');
      }, 16);
    }
    const statsObserver = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting && !e.target.dataset.counted) {
          e.target.dataset.counted = '1';
          const num = e.target.querySelector('.stat-num');
          if (num) {
            const text = num.textContent;
            const match = text.match(/(\d+)/);
            if (match) {
              const suffix = text.replace(match[0], '');
              num.dataset.suffix = suffix;
              animateCounter(num, parseInt(match[0]));
            }
          }
        }
      });
    }, {
      threshold: 0.5
    });
    document.querySelectorAll('.stats-row .col-6, .stats-row .col-md-3').forEach(el => statsObserver.observe(el));

    window.addEventListener('scroll', () => document.getElementById('mainNav')?.classList.toggle('scrolled', window.scrollY > 50));

    // Typewriter animation
    const words = ['Dream Job', 'Career Goals', 'Top Companies', 'Future Success'];
    let wi = 0,
      ci = 0,
      del = false;

    function typeWriter() {
      const el = document.getElementById('typed-word');
      if (!el) return;
      const word = words[wi];
      if (!del) {
        el.textContent = word.substring(0, ci + 1);
        ci++;
        if (ci === word.length) {
          del = true;
          setTimeout(typeWriter, 4000);
          return;
        }
      } else {
        el.textContent = word.substring(0, ci - 1);
        ci--;
        if (ci === 0) {
          del = false;
          wi = (wi + 1) % words.length;
        }
      }
      setTimeout(typeWriter, deleting ? 120 : 180);
    }
    setTimeout(typeWriter, 3000);

    // ── Canvas particle web animation ──
    (function() {
      const cv = document.getElementById('heroCanvas');
      if (!cv) return;
      const cx = cv.getContext('2d');

      function resize() {
        cv.width = cv.offsetWidth;
        cv.height = cv.offsetHeight;
      }
      resize();
      window.addEventListener('resize', resize);
      const N = 60;
      const pts = Array.from({
        length: N
      }, () => ({
        x: Math.random() * cv.width,
        y: Math.random() * cv.height,
        r: Math.random() * 1.8 + 0.5,
        vx: (Math.random() - 0.5) * 0.35,
        vy: (Math.random() - 0.5) * 0.35,
        pulse: Math.random() * Math.PI * 2
      }));
      let frame = 0;

      function draw() {
        cx.clearRect(0, 0, cv.width, cv.height);
        const dark = document.documentElement.getAttribute('data-theme') !== 'light';
        frame++;
        pts.forEach(p => {
          p.x += p.vx;
          p.y += p.vy;
          p.pulse += 0.02;
          if (p.x < 0 || p.x > cv.width) p.vx *= -1;
          if (p.y < 0 || p.y > cv.height) p.vy *= -1;
          const alpha = (0.15 + 0.1 * Math.sin(p.pulse)) * (dark ? 1 : 0.6);
          cx.beginPath();
          cx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          cx.fillStyle = dark ? `rgba(14,165,233,${alpha})` : `rgba(2,132,199,${alpha})`;
          cx.fill();
        });
        for (let i = 0; i < N; i++)
          for (let j = i + 1; j < N; j++) {
            const dx = pts[i].x - pts[j].x,
              dy = pts[i].y - pts[j].y;
            const d = Math.sqrt(dx * dx + dy * dy);
            if (d < 110) {
              const a = (dark ? 0.12 : 0.07) * (1 - d / 110);
              cx.beginPath();
              cx.moveTo(pts[i].x, pts[i].y);
              cx.lineTo(pts[j].x, pts[j].y);
              cx.strokeStyle = dark ? `rgba(14,165,233,${a})` : `rgba(2,132,199,${a})`;
              cx.lineWidth = 0.6;
              cx.stroke();
            }
          }
        requestAnimationFrame(draw);
      }
      draw();
    })();

    // ── Scroll reveal animation ──
    const revealEls = document.querySelectorAll('.reveal-on-scroll');


    // ── Counter animation ──
    function animateCounter(el, target, duration = 1800) {
      let startTime = null;

      function step(ts) {
        if (!startTime) startTime = ts;
        const prog = Math.min((ts - startTime) / duration, 1);
        el.textContent = Math.floor(prog * target) + (el.dataset.suffix || '');
        if (prog < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }
    const counterObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const el = e.target;
          animateCounter(el, parseInt(el.dataset.target));
          counterObs.unobserve(el);
        }
      });
    }, {
      threshold: 0.5
    });
    document.querySelectorAll('[data-target]').forEach(el => counterObs.observe(el));

    // ── Canvas particle background in hero ──
    (function() {
      const canvas = document.createElement('canvas');
      canvas.style.cssText = 'position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:1;opacity:0.6;';
      const hero = document.querySelector('.hero');
      if (!hero) return;
      hero.style.position = 'relative';
      hero.insertBefore(canvas, hero.firstChild);
      const ctx = canvas.getContext('2d');

      function resize() {
        canvas.width = hero.offsetWidth;
        canvas.height = hero.offsetHeight;
      }
      resize();
      window.addEventListener('resize', resize);
      const pts = Array.from({
        length: 55
      }, () => ({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height,
        r: Math.random() * 1.5 + 0.4,
        vx: (Math.random() - 0.5) * 0.3,
        vy: (Math.random() - 0.5) * 0.3
      }));

      function drawPts() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        const dk = document.documentElement.getAttribute('data-theme') === 'dark';
        pts.forEach(p => {
          p.x += p.vx;
          p.y += p.vy;
          if (p.x < 0 || p.x > canvas.width) p.vx *= -1;
          if (p.y < 0 || p.y > canvas.height) p.vy *= -1;
          ctx.beginPath();
          ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
          ctx.fillStyle = dk ? 'rgba(14,165,233,0.5)' : 'rgba(14,165,233,0.3)';
          ctx.fill();
        });
        pts.forEach((a, i) => pts.slice(i + 1).forEach(b => {
          const d = Math.hypot(a.x - b.x, a.y - b.y);
          if (d < 110) {
            ctx.beginPath();
            ctx.moveTo(a.x, a.y);
            ctx.lineTo(b.x, b.y);
            ctx.strokeStyle = dk ? `rgba(14,165,233,${0.15*(1-d/110)})` : `rgba(14,165,233,${0.08*(1-d/110)})`;
            ctx.lineWidth = 0.6;
            ctx.stroke();
          }
        }));
        requestAnimationFrame(drawPts);
      }
      drawPts();
    })();

    // ── Typing animation for hero heading ──
    (function() {
      const words = ['Dream Job', 'Top Company', 'Better Future', 'Higher Salary'];
      let wi = 0,
        ci = 0,
        deleting = false;
      const el = document.getElementById('typed-word') || document.getElementById('typingWord');
      if (!el) return;

      function type() {
        const w = words[wi];
        el.textContent = deleting ? w.substring(0, ci--) : w.substring(0, ci++);
        if (!deleting && ci > w.length) {
          setTimeout(() => {
            deleting = true;
            type();
          }, 1600);
          return;
        }
        if (deleting && ci < 0) {
          deleting = false;
          wi = (wi + 1) % words.length;
          ci = 0;
        }
        setTimeout(type, deleting ? 80 : 150);
      }
      type();
    })();

    // ── Scroll reveal for sections ──
    const revObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.style.opacity = '1';
          e.target.style.transform = 'translateY(0)';
          revObs.unobserve(e.target);
        }
      });
    }, {
      threshold: 0.12
    });
    document.querySelectorAll('.feat,.step,.cat-chip,.cta-section').forEach(el => {
      el.style.cssText += 'opacity:0;transform:translateY(22px);transition:opacity 0.55s ease,transform 0.55s ease;';
      revObs.observe(el);
    });

    window.addEventListener('scroll', () => document.getElementById('mainNav')?.classList.toggle('scrolled', window.scrollY > 50));
  </script>
</body>

</html>