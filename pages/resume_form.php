<?php
include '../includes/auth.php'; include '../includes/db.php'; include '../includes/analyzer.php';
$user_id=$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']=='POST'){
    $data=$_POST;
    $cat=mysqli_real_escape_string($conn,$data['job_category']??'it');
    $rd=mysqli_real_escape_string($conn,json_encode($data));
    mysqli_query($conn,"INSERT INTO resumes(user_id,input_type,job_category,resume_data)VALUES('$user_id','form','$cat','$rd')");
    $resume_id=mysqli_insert_id($conn);
    $result=analyzeResume($data,$resume_id,$user_id,$conn);
    $score=$result['score'];
    $missing=mysqli_real_escape_string($conn,json_encode($result['missing']??[]));
    $goals=mysqli_real_escape_string($conn,json_encode($result['career_goals']??[]));
    mysqli_query($conn,"UPDATE resumes SET score='$score',missing_skills='$missing',career_goals='$goals' WHERE id='$resume_id'");
    mysqli_query($conn,"INSERT INTO resume_history(user_id,resume_id,score,job_category)VALUES('$user_id','$resume_id','$score','$cat')");
    header("Location: resume_result.php?id=$resume_id"); exit();
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Analyze Resume — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
[data-theme="dark"] body{background:#040d1a;}
[data-theme="light"] body{background:#f0f9ff;}
.page-wrap{max-width:900px;margin:0 auto;padding:30px 16px 60px;}

/* Strength meter top bar */
.strength-top{background:var(--card);border:1px solid var(--card-border);border-radius:16px;padding:18px 22px;margin-bottom:20px;animation:fadeUp 0.3s ease both;}
[data-theme="light"] .strength-top{background:#fff;border-color:#bae6fd;}
.str-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;}
.str-title{font-weight:700;color:var(--text);font-size:0.88rem;display:flex;align-items:center;gap:7px;}
[data-theme="light"] .str-title{color:#0c2340;}
.str-val{font-size:0.82rem;font-weight:700;color:var(--primary);}
.str-track{background:var(--card-border);border-radius:8px;height:10px;overflow:hidden;position:relative;}
[data-theme="light"] .str-track{background:#e0f2fe;}
.str-fill{height:100%;border-radius:8px;width:0%;transition:width 0.5s cubic-bezier(0.34,1.3,0.64,1),background 0.4s;background:#ef4444;}
.str-marks{display:flex;justify-content:space-between;margin-top:5px;}
.str-marks span{font-size:0.68rem;color:var(--text-muted);}
[data-theme="light"] .str-marks span{color:#0369a1;}

/* Section card */
.sec{background:var(--card);border:1px solid var(--card-border);border-radius:18px;padding:22px;margin-bottom:18px;animation:fadeUp 0.4s ease both;}
[data-theme="light"] .sec{background:#fff;border-color:#bae6fd;}
.sec:nth-child(2){animation-delay:0.06s;}
.sec:nth-child(3){animation-delay:0.12s;}
.sec:nth-child(4){animation-delay:0.18s;}
.sec:nth-child(5){animation-delay:0.24s;}
.sec:nth-child(6){animation-delay:0.30s;}
@keyframes fadeUp{from{opacity:0;transform:translateY(16px);}to{opacity:1;transform:translateY(0);}}

.sec-hd{display:flex;align-items:center;gap:8px;margin-bottom:18px;padding-bottom:12px;border-bottom:1px solid var(--card-border);font-weight:700;color:var(--text);font-size:0.9rem;}
[data-theme="light"] .sec-hd{border-color:#e0f2fe;color:#0c2340;}
.sec-hd i{color:var(--primary);}

/* ── JOB CATEGORY — Image 2 style: big cards 4 per row, 2 rows ── */
.cat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;}
@media(max-width:640px){.cat-grid{grid-template-columns:repeat(2,1fr);}}

.cat-card{border:2px solid var(--card-border);border-radius:16px;padding:22px 12px 16px;cursor:pointer;text-align:center;background:var(--card);transition:all 0.25s;position:relative;overflow:hidden;}
[data-theme="light"] .cat-card{background:#fff;border-color:#e0e7ef;}
.cat-card input[type=radio]{position:absolute;opacity:0;pointer-events:none;}

/* Big icon style like Image 2 */
.cat-card .c-icon{width:52px;height:52px;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;font-size:1.5rem;transition:transform 0.25s;}
.cat-card .c-name{font-size:0.82rem;font-weight:700;color:var(--text-muted);transition:color 0.25s;}
[data-theme="light"] .cat-card .c-name{color:#334155;}

/* Hover & selected */
.cat-card:hover{transform:translateY(-4px);border-color:var(--primary);box-shadow:0 8px 24px rgba(14,165,233,0.18);}
.cat-card:hover .c-icon{transform:scale(1.1);}
.cat-card:hover .c-name{color:var(--primary);}
.cat-card.selected{border-color:var(--primary);background:rgba(14,165,233,0.06);box-shadow:0 6px 20px rgba(14,165,233,0.2);}
[data-theme="light"] .cat-card.selected{background:#e0f2fe;}
.cat-card.selected .c-name{color:var(--primary);font-weight:800;}

/* Tick badge */
.c-tick{position:absolute;top:8px;right:8px;width:20px;height:20px;background:var(--primary);border-radius:50%;display:none;align-items:center;justify-content:center;}
.cat-card.selected .c-tick{display:flex;}
.c-tick i{color:#fff;font-size:0.65rem;}

/* Form fields */
.form-label{font-size:0.76rem;font-weight:700;color:var(--text-muted);margin-bottom:4px;text-transform:uppercase;letter-spacing:0.3px;display:block;}
[data-theme="light"] .form-label{color:#0369a1;}
.form-control,.form-select{background:var(--bg2)!important;border:1.5px solid var(--card-border)!important;color:var(--text)!important;border-radius:10px!important;font-size:0.86rem!important;padding:10px 14px!important;transition:all 0.2s;}
[data-theme="light"] .form-control,[data-theme="light"] .form-select{background:#f8fafc!important;border-color:#cbd5e1!important;color:#0c2340!important;}
.form-control:focus,.form-select:focus{border-color:var(--primary)!important;box-shadow:0 0 0 3px rgba(14,165,233,0.12)!important;outline:none!important;}
.form-control::placeholder{color:var(--text-muted)!important;font-size:0.8rem;}
textarea.form-control{resize:vertical;min-height:82px;}
.opt{background:rgba(14,165,233,0.08);color:#0ea5e9;font-size:0.67rem;font-weight:700;padding:2px 7px;border-radius:5px;margin-left:4px;text-transform:uppercase;}

/* Submit */
.submit-wrap{text-align:center;padding:6px 0;}
.go-btn{background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;border:none;border-radius:14px;padding:14px 44px;font-size:0.96rem;font-weight:700;cursor:pointer;transition:all 0.3s;display:inline-flex;align-items:center;gap:10px;overflow:hidden;position:relative;}
.go-btn::after{content:'';position:absolute;inset:0;background:rgba(255,255,255,0.1);transform:translateX(-100%);transition:0.35s;}
.go-btn:hover::after{transform:translateX(100%);}
.go-btn:hover{transform:translateY(-2px);box-shadow:0 12px 32px rgba(14,165,233,0.4);}
.go-btn:disabled{opacity:0.6;cursor:not-allowed;transform:none;}
.go-hint{font-size:0.75rem;color:var(--text-muted);margin-top:8px;}
[data-theme="light"] .go-hint{color:#0369a1;}

/* Loading overlay */
.lov{display:none;position:fixed;inset:0;background:rgba(4,13,26,0.88);z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:14px;}
[data-theme="light"] .lov{background:rgba(240,249,255,0.9);}
.spin{width:54px;height:54px;border:4px solid rgba(14,165,233,0.2);border-top:4px solid #0ea5e9;border-radius:50%;animation:spin 0.75s linear infinite;}
@keyframes spin{to{transform:rotate(360deg);}}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>
<?php include '../includes/navbar.php'; ?>

<div class="lov" id="lov">
  <div class="spin"></div>
  <div style="color:var(--primary);font-weight:700;font-size:1rem;">Analyzing your resume...</div>
  <div style="color:var(--text-muted);font-size:0.82rem;">Calculating ATS score across 7 sections</div>
</div>

<div class="section-header">
  <div class="container">
    <h4><i class="fas fa-search me-2" style="color:var(--primary);"></i>ATS Resume Analysis</h4>
    <p class="mb-0">Fill your resume details for instant ATS scoring with job-specific analysis</p>
  </div>
</div>

<div class="container">
<div class="page-wrap">
<form method="POST" id="resumeForm">

  <!-- Resume Strength Meter (top) -->
  <div class="strength-top">
    <div class="str-header">
      <div class="str-title"><i class="fas fa-tachometer-alt" style="color:var(--primary);"></i> Resume Strength Meter</div>
      <div class="str-val" id="strValTop">Weak — 0%</div>
    </div>
    <div class="str-track"><div class="str-fill" id="strFillTop"></div></div>
    <div class="str-marks"><span>Weak</span><span>Average</span><span>Strong</span><span>Excellent</span></div>
  </div>

  <!-- Job Category — Image 2 style -->
  <div class="sec">
    <div class="sec-hd"><i class="fas fa-briefcase"></i> Select Your Job Category <span style="color:#ef4444;margin-left:4px;">*</span></div>
    <div class="cat-grid">
      <?php
      $cats=[
        ['it',      'fas fa-code',          '#0ea5e9','rgba(14,165,233,0.12)',  'IT / Software'],
        ['medical', 'fas fa-heartbeat',      '#ef4444','rgba(239,68,68,0.12)',   'Medical / Healthcare'],
        ['teaching','fas fa-chalkboard-teacher','#f59e0b','rgba(245,158,11,0.12)','Teaching / Education'],
        ['finance', 'fas fa-chart-line',     '#10b981','rgba(16,185,129,0.12)',  'Finance / Accounting'],
        ['marketing','fas fa-bullhorn',      '#8b5cf6','rgba(139,92,246,0.12)',  'Marketing / HR'],
        ['engineering','fas fa-cogs',        '#06b6d4','rgba(6,182,212,0.12)',   'Engineering'],
        ['design',  'fas fa-paint-brush',    '#f97316','rgba(249,115,22,0.12)',  'Design / Creative'],
      ];
      foreach($cats as $c): ?>
      <label class="cat-card <?=$c[0]==='it'?'selected':''?>" id="cat_<?=$c[0]?>" onclick="selCat('<?=$c[0]?>')">
        <input type="radio" name="job_category" value="<?=$c[0]?>" <?=$c[0]==='it'?'checked':''?>>
        <div class="c-tick"><i class="fas fa-check"></i></div>
        <div class="c-icon" style="background:<?=$c[3]?>;"><i class="<?=$c[1]?>" style="color:<?=$c[2]?>;font-size:1.4rem;"></i></div>
        <div class="c-name"><?=$c[4]?></div>
      </label>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Personal Info -->
  <div class="sec">
    <div class="sec-hd"><i class="fas fa-user"></i> Personal Information</div>
    <div class="row g-3">
      <div class="col-md-4">
        <label class="form-label">Full Name <span style="color:#ef4444;">*</span></label>
        <input type="text" name="name" class="form-control" placeholder="Your full name" required oninput="updateStrength()">
      </div>
      <div class="col-md-4">
        <label class="form-label">Email <span style="color:#ef4444;">*</span></label>
        <input type="email" name="email" class="form-control" placeholder="you@email.com" required oninput="updateStrength()">
      </div>
      <div class="col-md-4">
        <label class="form-label">Phone <span style="color:#ef4444;">*</span></label>
        <input type="text" name="phone" class="form-control" placeholder="+91 9999999999" required oninput="updateStrength()">
      </div>
    </div>
  </div>

  <!-- Education -->
  <div class="sec">
    <div class="sec-hd"><i class="fas fa-graduation-cap"></i> Education</div>
    <label class="form-label">Education Details <span style="color:#ef4444;">*</span></label>
    <textarea name="education" class="form-control" rows="3"
      placeholder="BCA - Sri Bhuvanendra College, Karkala (2023–2026)&#10;12th - ABC School (2022)" required
      oninput="updateStrength()"></textarea>
  </div>

  <!-- Skills -->
  <div class="sec">
    <div class="sec-hd">
      <i class="fas fa-tools"></i> Skills
      <span style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.25);color:#10b981;padding:2px 9px;border-radius:6px;font-size:0.68rem;font-weight:700;margin-left:4px;letter-spacing:0.3px;">ATS SCORED</span>
    </div>
    <label class="form-label">Skills (comma separated) <span style="color:#ef4444;">*</span></label>
    <input type="text" name="skills" class="form-control"
      placeholder="PHP, MySQL, HTML, CSS, JavaScript, Python..." required
      oninput="updateStrength()">
  </div>

  <!-- Experience, Projects, Certs, Extras -->
  <div class="sec">
    <div class="sec-hd"><i class="fas fa-layer-group"></i> Experience, Projects & More</div>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Work Experience <span class="opt">optional</span></label>
        <textarea name="experience" class="form-control" rows="3"
          placeholder="Internship at XYZ (2024)&#10;Role: Web Developer" oninput="updateStrength()"></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Projects <span class="opt">optional</span></label>
        <textarea name="projects" class="form-control" rows="3"
          placeholder="E-Commerce — PHP, MySQL&#10;Portfolio — HTML, CSS, JS" oninput="updateStrength()"></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Certifications <span class="opt">optional</span></label>
        <textarea name="certifications" class="form-control" rows="2"
          placeholder="Python — Coursera (2024)" oninput="updateStrength()"></textarea>
      </div>
      <div class="col-md-6">
        <label class="form-label">Extracurriculars <span class="opt">optional</span></label>
        <textarea name="extracurriculars" class="form-control" rows="2"
          placeholder="NSS, Cricket Team, Coding Club" oninput="updateStrength()"></textarea>
      </div>
    </div>
  </div>

  <!-- Submit -->
  <div class="submit-wrap">
    <button type="submit" class="go-btn" id="goBtn">
      <i class="fas fa-rocket"></i> Get My ATS Score
    </button>
    <div class="go-hint"><i class="fas fa-bolt me-1" style="color:#10b981;"></i>Score ready in under 3 seconds</div>
  </div>

</form>
</div>
</div>

<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme.js"></script>
<script>
// Category selection
function selCat(v){
  document.querySelectorAll('.cat-card').forEach(c=>c.classList.remove('selected'));
  document.getElementById('cat_'+v).classList.add('selected');
  document.querySelector(`input[value="${v}"]`).checked=true;
  updateStrength();
}

// ATS keywords
const atsKW=['php','mysql','html','css','javascript','python','java','sql','react','nodejs','bootstrap','git','linux','mongodb','django','aws','machine learning','data analysis','communication','teamwork','leadership','typescript','docker','excel','c++','figma','photoshop','tally','nursing','teaching','matlab','jquery','wordpress','ms office','java','kotlin','swift','flutter'];

// Live strength meter updates from ALL fields
function updateStrength(){
  let score=0;
  const name=document.querySelector('[name=name]')?.value.trim();
  const email=document.querySelector('[name=email]')?.value.trim();
  const phone=document.querySelector('[name=phone]')?.value.trim();
  const edu=document.querySelector('[name=education]')?.value.trim();
  const skills=document.querySelector('[name=skills]')?.value.trim();
  const exp=document.querySelector('[name=experience]')?.value.trim();
  const proj=document.querySelector('[name=projects]')?.value.trim();
  const cert=document.querySelector('[name=certifications]')?.value.trim();
  const extra=document.querySelector('[name=extracurriculars]')?.value.trim();

  if(name && name.length>2) score+=10;
  if(email && email.includes('@')) score+=5;
  if(phone && phone.length>8) score+=5;
  if(edu && edu.length>10) score+=15;

  if(skills){
    const arr=skills.split(',').map(s=>s.trim().toLowerCase()).filter(Boolean);
    const matched=arr.filter(s=>atsKW.some(k=>s.includes(k)||k.includes(s))).length;
    score+=Math.min(30,Math.round((matched/Math.max(arr.length,1))*30*(arr.length>=4?1:0.6)));
  }

  if(exp && exp.length>10) score+=15;
  if(proj && proj.length>10) score+=10;
  if(cert && cert.length>5) score+=5;
  if(extra && extra.length>5) score+=5;

  score=Math.min(100,score);
  const fill=document.getElementById('strFillTop');
  const val=document.getElementById('strValTop');
  fill.style.width=score+'%';

  let label,color;
  if(score>=80){color='#10b981';label='Excellent';}
  else if(score>=55){color='#0ea5e9';label='Strong';}
  else if(score>=30){color='#f59e0b';label='Average';}
  else{color='#ef4444';label='Weak';}

  fill.style.background=color;
  val.style.color=color;
  val.textContent=label+' — '+score+'%';
}

// Submit
document.getElementById('resumeForm').addEventListener('submit',function(){
  document.getElementById('lov').style.display='flex';
  document.getElementById('goBtn').disabled=true;
  document.getElementById('goBtn').innerHTML='<i class="fas fa-spinner fa-spin"></i> Analyzing...';
});

window.addEventListener('scroll',()=>document.getElementById('mainNav')?.classList.toggle('scrolled',window.scrollY>50));
</script>
</body></html>
