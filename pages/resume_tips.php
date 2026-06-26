<?php include '../includes/auth.php'; include '../includes/analyzer.php'; $cats=getJobCategories(); ?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Resume Tips - IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
<style>
.tip-card{background:var(--card);border:1px solid var(--card-border);border-radius:14px;padding:20px;margin-bottom:14px;transition:all 0.2s;}
.tip-card:hover{border-color:var(--primary);transform:translateX(4px);}
.cat-tab{background:none;border:2px solid var(--card-border);color:var(--text-muted);font-weight:600;font-size:0.82rem;padding:8px 16px;border-radius:10px;cursor:pointer;transition:all 0.2s;white-space:nowrap;}
.cat-tab.active{background:var(--primary);color:#fff;border-color:var(--primary);}
.kw-chip{background:rgba(99,102,241,0.12);border:1px solid rgba(99,102,241,0.25);color:var(--primary);padding:4px 12px;border-radius:20px;font-size:0.78rem;font-weight:600;display:inline-block;margin:3px;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto gap-1">
        <li><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
        <li><a class="nav-link" href="resume_form.php"><i class="fas fa-search me-1"></i>Analyze</a></li>
        <li><a class="nav-link active" href="resume_tips.php"><i class="fas fa-lightbulb me-1"></i>Tips</a></li>
        <li><a class="nav-link" href="../logout.php" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="section-header">
  <div class="container">
    <h4><i class="fas fa-lightbulb me-2" style="color:#f59e0b;"></i>Resume Tips by Job Category</h4>
    <p class="mb-0">Job-specific ATS keywords, tips, and common mistakes to avoid</p>
  </div>
</div>
<div class="container py-4">
  <!-- Category Tabs -->
  <div class="d-flex gap-2 flex-wrap mb-4" id="catTabs">
    <?php $first=true; foreach($cats as $name=>$info): ?>
    <button class="cat-tab <?=$first?'active':''?>" onclick="showCat('<?=htmlspecialchars(addslashes($name))?>')" id="tab_<?=md5($name)?>">
      <i class="<?=$info['icon']?> me-1" style="color:<?=$first?'#fff':$info['color']?>;"></i><?=$name?>
    </button>
    <?php $first=false; endforeach; ?>
  </div>

  <?php $first=true; foreach($cats as $name=>$info): ?>
  <div id="cat_<?=md5($name)?>" class="cat-content" style="display:<?=$first?'block':'none'?>;">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="glass-card p-4">
          <div style="width:54px;height:54px;background:<?=$info['color']?>18;border-radius:16px;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
            <i class="<?=$info['icon']?>" style="color:<?=$info['color']?>;font-size:1.4rem;"></i>
          </div>
          <h5 style="color:var(--text);font-weight:800;margin-bottom:8px;"><?=$name?></h5>
          <p style="color:var(--text-muted);font-size:0.88rem;margin-bottom:20px;">ATS keywords and tips for <?=$name?> jobs</p>
          <div style="font-size:0.8rem;font-weight:700;color:var(--text-muted);margin-bottom:10px;text-transform:uppercase;letter-spacing:0.5px;">Top ATS Keywords</div>
          <?php foreach($info['keywords'] as $kw): ?>
          <span class="kw-chip"><?=$kw?></span>
          <?php endforeach; ?>
          <div class="mt-3">
            <a href="resume_form.php" class="btn btn-primary w-100 btn-sm"><i class="fas fa-rocket me-1"></i>Analyze <?=$name?> Resume</a>
          </div>
        </div>
      </div>
      <div class="col-md-8">
        <?php
        $tips=[
          'IT / Software'=>[['fas fa-code','var(--primary)','Use Specific Technologies','Mention exact versions and technologies like React 18, PHP 8, MySQL 8. Avoid vague terms like good programming skills.'],['fas fa-project-diagram','#10b981','Quantify Your Projects','Say Built an e-commerce site with 500+ products instead of just made a website.'],['fas fa-certificate','#f59e0b','Add Online Certifications','AWS, Google, Coursera certifications boost ATS score significantly.'],['fas fa-github','#0ea5e9','Include GitHub Link','Recruiters check GitHub. Add it in personal info section with active repositories.'],['fas fa-exclamation-triangle','#ef4444','Avoid These Mistakes','Do not use tables in resume. Avoid graphics. Use simple fonts. No photos.']],
          'Medical / Healthcare'=>[['fas fa-heartbeat','#ef4444','Highlight Clinical Experience','Mention specific departments worked in like ICU, Pediatrics, Emergency with duration.'],['fas fa-pills','#f59e0b','List Medical Skills','Include specific skills like CPR certified, venipuncture, patient assessment, vital signs monitoring.'],['fas fa-hospital','var(--primary)','Add Hospital/Clinic Names','Name the hospitals or clinics you worked at. This builds credibility with recruiters.'],['fas fa-certificate','#10b981','Include Licenses','Add your medical license or registration number. Nursing council registration is must.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Do not use casual language. Use professional medical terminology. Include all certifications.']],
          'Teaching / Education'=>[['fas fa-chalkboard-teacher','#f59e0b','Mention Subjects Taught','Specify subjects like Mathematics for Grade 9-12 instead of just taught math.'],['fas fa-users','var(--primary)','Highlight Student Results','Mention achievements like improved class average by 20% or 95% pass rate.'],['fas fa-laptop','#10b981','Add Technology Skills','Include MS Office, Smart Board, Google Classroom, Zoom, online teaching tools.'],['fas fa-book','#0ea5e9','List Curriculum Knowledge','Mention CBSE, ICSE, State Board experience. This helps ATS filter candidates.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Do not forget to include your B.Ed or teaching certification. List all subjects you can teach.']],
          'Finance / Accounting'=>[['fas fa-calculator','#10b981','Mention Accounting Software','List specific software like Tally ERP 9, SAP FICO, QuickBooks, Zoho Books.'],['fas fa-rupee-sign','#f59e0b','Quantify Financial Work','Say Managed accounts worth 50 lakhs instead of handled large accounts.'],['fas fa-file-invoice','var(--primary)','Add Tax Knowledge','Mention GST filing, Income Tax, TDS, audit experience with specific years.'],['fas fa-chart-line','#0ea5e9','Include Certifications','CA Inter, CMA, ACCA, B.Com certifications are highly valued ATS keywords.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Never leave out software skills. Always mention the size of accounts managed.']],
          'Marketing / HR'=>[['fas fa-bullhorn','#8b5cf6','Show Campaign Results','Say Increased Instagram followers by 5000 in 3 months instead of managed social media.'],['fas fa-search','#0ea5e9','Add SEO and Analytics','Mention Google Analytics, SEMrush, Ahrefs experience. These are top ATS keywords.'],['fas fa-users','#10b981','HR Skills to Mention','Include recruitment, onboarding, payroll, HRMS tools, employee relations, appraisals.'],['fas fa-palette','#f59e0b','Design Tools Matter','Canva, Photoshop, Premiere Pro, Figma boost your marketing resume significantly.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Do not be vague. Always include numbers and results. Mention specific platforms used.']],
          'Engineering'=>[['fas fa-drafting-compass','#0ea5e9','Software is Critical','Mention AutoCAD version, MATLAB, SolidWorks, ANSYS, STAAD Pro with years of experience.'],['fas fa-hard-hat','#f59e0b','Add Project Details','Mention the scale of projects like Designed bridge with span of 50 meters or installed 100KW system.'],['fas fa-cogs','var(--primary)','Certifications Help','AutoCAD certified, PMP, Six Sigma, ISO certifications are valued ATS keywords.'],['fas fa-industry','#10b981','Include Industry Experience','Mention manufacturing, construction, oil and gas, power sector experience specifically.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Never leave out software skills. Engineers must quantify all project work done.']],
          'Design / Creative'=>[['fas fa-paint-brush','#f97316','List Design Tools','Mention Adobe Creative Suite, Figma, Sketch, XD, After Effects with proficiency level.'],['fas fa-link','#8b5cf6','Add Portfolio Link','Include Behance, Dribbble or personal portfolio website. This is essential for design jobs.'],['fas fa-layer-group','var(--primary)','Mention Design Process','Include wireframing, prototyping, user research, usability testing in your skills.'],['fas fa-certificate','#10b981','Show Style Versatility','Mention different design styles like minimalist, material design, flat design experience.'],['fas fa-exclamation-triangle','#ef4444','Common Mistakes','Never use a graphic heavy resume for ATS. Use simple text resume for applications.']],
        ];
        $catTips=$tips[$name]??$tips['IT / Software'];
        foreach($catTips as $tip): ?>
        <div class="tip-card">
          <div class="d-flex align-items-start gap-3">
            <div style="width:40px;height:40px;background:<?=$tip[1]?>18;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <i class="<?=$tip[0]?>" style="color:<?=$tip[1]?>;"></i>
            </div>
            <div>
              <div style="font-weight:700;color:var(--text);margin-bottom:4px;"><?=$tip[2]?></div>
              <div style="color:var(--text-muted);font-size:0.87rem;line-height:1.6;"><?=$tip[3]?></div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
  <?php $first=false; endforeach; ?>
</div>
<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const catMap=<?php $m=[]; foreach($cats as $n=>$i) $m[$n]=md5($n); echo json_encode($m); ?>;
function showCat(name){
  document.querySelectorAll('.cat-content').forEach(c=>c.style.display='none');
  document.querySelectorAll('.cat-tab').forEach(b=>b.classList.remove('active'));
  const key=catMap[name];
  if(key){document.getElementById('cat_'+key).style.display='block';document.getElementById('tab_'+key).classList.add('active');}
}
window.addEventListener('scroll',()=>document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>50));
</script>
</body></html>
