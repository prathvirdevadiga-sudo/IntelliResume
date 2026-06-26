<?php
include '../includes/auth.php'; include '../includes/db.php';
$user_id=$_SESSION['user_id']; $user_name=$_SESSION['user_name'];
$prefill=[];
if(!empty($_GET['prefill'])){
    $rid=intval($_GET['prefill']);
    $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT resume_data FROM resumes WHERE id='$rid' AND user_id='$user_id'"));
    if($r) $prefill=json_decode($r['resume_data'],true)??[];
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Create Resume - IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
<style>
/* Templates */
.tpl-card{border:2px solid var(--card-border);border-radius:12px;padding:10px;cursor:pointer;transition:all 0.2s;text-align:center;background:var(--card);}
.tpl-card:hover{border-color:var(--primary);}
.tpl-card.active{border-color:var(--primary);background:rgba(99,102,241,0.08);}
.tpl-card span{font-size:0.78rem;font-weight:600;color:var(--text);display:block;margin-top:6px;}
/* Preview templates */
#resumePreview{padding:36px;min-height:600px;font-size:13px;line-height:1.7;}
/* Template 1 - Modern */
.tpl-modern{background:#fff;color:#1a1a2e;font-family:'Plus Jakarta Sans',sans-serif;}
.tpl-modern .r-header{border-left:5px solid var(--primary);padding-left:16px;margin-bottom:16px;}
.tpl-modern .r-name{font-size:22px;font-weight:800;color:#1a1a2e;}
.tpl-modern .r-title{color:var(--primary);font-weight:600;font-size:13px;}
.tpl-modern .r-contact{font-size:11px;color:#555;display:flex;flex-wrap:wrap;gap:12px;margin-top:6px;}
.tpl-modern .r-sec{font-size:10.5px;font-weight:800;color:var(--primary-dark);text-transform:uppercase;letter-spacing:1.5px;border-bottom:2px solid var(--primary);padding-bottom:4px;margin:16px 0 8px;}
.tpl-modern .skill-chip{background:#ede9fe;color:var(--primary-dark);padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;display:inline-block;margin:2px;}
.tpl-modern .ats-ok{background:#d1fae5;color:#065f46;padding:1px 6px;border-radius:4px;font-size:9px;font-weight:700;margin-left:4px;}
.tpl-modern p{color:#374151;margin-bottom:4px;}
/* Template 2 - Classic */
.tpl-classic{background:#fff;color:#1a1a2e;font-family:'Times New Roman',serif;}
.tpl-classic .r-name{font-size:24px;font-weight:700;text-align:center;border-bottom:2px solid #333;padding-bottom:8px;margin-bottom:8px;}
.tpl-classic .r-contact{text-align:center;font-size:11px;color:#555;margin-bottom:14px;}
.tpl-classic .r-sec{font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #333;margin:14px 0 7px;color:#1a1a2e;}
.tpl-classic .skill-chip{background:#f3f4f6;color:#1a1a2e;border:1px solid #ddd;padding:2px 8px;border-radius:4px;font-size:11px;display:inline-block;margin:2px;}
.tpl-classic p{color:#374151;margin-bottom:3px;}
/* Template 3 - Minimal */
.tpl-minimal{background:#fff;color:#0f172a;font-family:'Plus Jakarta Sans',sans-serif;}
.tpl-minimal .r-name{font-size:28px;font-weight:800;color:#0f172a;margin-bottom:4px;}
.tpl-minimal .r-contact{font-size:11px;color:#64748b;display:flex;flex-wrap:wrap;gap:16px;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #e2e8f0;}
.tpl-minimal .r-sec{font-size:11px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:2px;margin:16px 0 8px;}
.tpl-minimal .skill-chip{background:#f8faff;border:1px solid #e2e8f0;color:#475569;padding:3px 10px;border-radius:6px;font-size:11px;display:inline-block;margin:2px;}
.tpl-minimal p{color:#475569;margin-bottom:3px;}
/* Template 4 - Creative */
.tpl-creative{background:#fff;color:#1a1a2e;font-family:'Plus Jakarta Sans',sans-serif;display:grid;grid-template-columns:1fr 2fr;gap:0;}
.tpl-creative .sidebar{background:var(--primary);color:#fff;padding:24px 16px;}
.tpl-creative .main{padding:24px;}
.tpl-creative .r-name{font-size:20px;font-weight:800;color:#fff;margin-bottom:4px;}
.tpl-creative .r-title-s{color:rgba(255,255,255,0.75);font-size:11px;margin-bottom:16px;}
.tpl-creative .s-sec{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,0.6);border-bottom:1px solid rgba(255,255,255,0.2);padding-bottom:4px;margin:14px 0 6px;}
.tpl-creative .skill-chip-s{background:rgba(255,255,255,0.15);color:#fff;padding:3px 8px;border-radius:6px;font-size:10px;display:inline-block;margin:2px;}
.tpl-creative .r-sec{font-size:11px;font-weight:700;color:var(--primary);text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #e0e7ff;padding-bottom:4px;margin:14px 0 7px;}
.tpl-creative p{color:#374151;font-size:12px;margin-bottom:3px;}
.preview-wrap{background:white;border-radius:12px;overflow:hidden;box-shadow:0 8px 40px rgba(0,0,0,0.15);}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg" id="mainNav">
  <div class="container">
    <a class="navbar-brand" href="index.php"><i class="fas fa-brain me-2"></i>Intelli<span>Resume</span></a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav" style="color:var(--text);"><i class="fas fa-bars"></i></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav ms-auto gap-1">
        <li><a class="nav-link" href="dashboard.php"><i class="fas fa-home me-1"></i>Dashboard</a></li>
        <li><a class="nav-link" href="resume_form.php"><i class="fas fa-search me-1"></i>Analyze</a></li>
        <li><a class="nav-link active" href="create_resume.php"><i class="fas fa-file-alt me-1"></i>Create</a></li>
        <li><a class="nav-link" href="../logout.php" style="color:#ef4444!important;"><i class="fas fa-sign-out-alt me-1"></i>Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="section-header">
  <div class="container">
    <h4><i class="fas fa-file-alt me-2" style="color:var(--primary);"></i>ATS-Friendly Resume Builder</h4>
    <p class="mb-0">Choose a template, fill details, preview live and download PDF</p>
  </div>
</div>
<div class="container-fluid py-4 px-4">
<div class="row g-4">
  <!-- Form -->
  <div class="col-lg-4">
    <div class="glass-card p-4" style="position:sticky;top:80px;max-height:87vh;overflow-y:auto;">
      <!-- Template Selector -->
      <h6 style="color:var(--text);font-weight:700;margin-bottom:12px;"><i class="fas fa-palette me-2" style="color:var(--accent);"></i>Choose Template</h6>
      <div class="row g-2 mb-4">
        <div class="col-6"><div class="tpl-card active" onclick="setTemplate('modern',this)"><div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));height:40px;border-radius:6px;border-left:4px solid #a78bfa;"></div><span>Modern</span></div></div>
        <div class="col-6"><div class="tpl-card" onclick="setTemplate('classic',this)"><div style="background:#f8f8f8;height:40px;border-radius:6px;border:2px solid #333;"></div><span>Classic</span></div></div>
        <div class="col-6"><div class="tpl-card" onclick="setTemplate('minimal',this)"><div style="background:#fff;height:40px;border-radius:6px;border-bottom:2px solid #94a3b8;"></div><span>Minimal</span></div></div>
        <div class="col-6"><div class="tpl-card" onclick="setTemplate('creative',this)"><div style="background:linear-gradient(90deg,var(--primary) 40%,#f3f4f6 40%);height:40px;border-radius:6px;"></div><span>Creative</span></div></div>
      </div>
      <!-- Fields -->
      <h6 style="color:var(--text);font-weight:700;margin-bottom:12px;"><i class="fas fa-edit me-2" style="color:var(--primary);"></i>Your Details</h6>
      <div class="mb-2"><label class="form-label">Full Name</label><input type="text" id="r_name" class="form-control" value="<?=htmlspecialchars($prefill['name']??$user_name)?>"></div>
      <div class="mb-2"><label class="form-label">Job Title</label><input type="text" id="r_title" class="form-control" placeholder="e.g. BCA Graduate | Web Developer"></div>
      <div class="mb-2"><label class="form-label">Email</label><input type="text" id="r_email" class="form-control" value="<?=htmlspecialchars($prefill['email']??"")?>"></div>
      <div class="mb-2"><label class="form-label">Phone</label><input type="text" id="r_phone" class="form-control" value="<?=htmlspecialchars($prefill['phone']??"")?>"></div>
      <div class="mb-2"><label class="form-label">LinkedIn</label><input type="text" id="r_linkedin" class="form-control" value="<?=htmlspecialchars($prefill['linkedin']??"")?>"></div>
      <div class="mb-2"><label class="form-label">GitHub</label><input type="text" id="r_github" class="form-control" value="<?=htmlspecialchars($prefill['github']??"")?>"></div>
      <div class="mb-2"><label class="form-label">Professional Summary</label><textarea id="r_objective" class="form-control" rows="2" placeholder="Motivated BCA student..."></textarea></div>
      <div class="mb-2"><label class="form-label">Education</label><textarea id="r_education" class="form-control" rows="2"><?=htmlspecialchars($prefill['education']??"")?></textarea></div>
      <div class="mb-2"><label class="form-label">Skills <small style="color:var(--text-muted);">(comma separated)</small></label><input type="text" id="r_skills" class="form-control" value="<?=htmlspecialchars($prefill['skills']??"")?>"></div>
      <div class="mb-2"><label class="form-label">Experience</label><textarea id="r_experience" class="form-control" rows="2"><?=htmlspecialchars($prefill['experience']??"")?></textarea></div>
      <div class="mb-2"><label class="form-label">Projects</label><textarea id="r_projects" class="form-control" rows="2"><?=htmlspecialchars($prefill['projects']??"")?></textarea></div>
      <div class="mb-2"><label class="form-label">Certifications</label><textarea id="r_certifications" class="form-control" rows="2"><?=htmlspecialchars($prefill['certifications']??"")?></textarea></div>
      <div class="mb-3"><label class="form-label">Extracurriculars</label><textarea id="r_extracurriculars" class="form-control" rows="2"><?=htmlspecialchars($prefill['extracurriculars']??"")?></textarea></div>
      <button onclick="updatePreview()" class="btn btn-primary w-100 mb-2"><i class="fas fa-eye me-2"></i>Preview Resume</button>
      <button onclick="downloadPDF()" class="btn btn-success w-100 mb-2"><i class="fas fa-file-pdf me-2"></i>Download as PDF</button>
      <button onclick="downloadDOCX()" class="btn w-100 mb-2" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:12px;padding:10px;font-weight:700;"><i class="fas fa-file-word me-2"></i>Download as DOCX</button>
      <button onclick="analyzeCreated()" class="btn w-100" style="background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;border:none;border-radius:12px;padding:10px;font-weight:700;"><i class="fas fa-rocket me-2"></i>Analyze This Resume</button>
    </div>
  </div>
  <!-- Preview -->
  <div class="col-lg-8">
    <div class="glass-card p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span style="color:var(--text);font-weight:600;font-size:0.9rem;"><i class="fas fa-eye me-2" style="color:var(--primary);"></i>Live Preview</span>
        <div class="d-flex gap-2 align-items-center">
          <span id="tplBadge" style="background:rgba(99,102,241,0.15);color:#a5b4fc;border:1px solid rgba(99,102,241,0.3);padding:4px 12px;border-radius:8px;font-size:0.76rem;font-weight:600;">Modern Template</span>
          <span style="background:rgba(16,185,129,0.15);color:#10b981;border:1px solid rgba(16,185,129,0.3);padding:4px 12px;border-radius:8px;font-size:0.76rem;font-weight:600;"><i class="fas fa-check me-1"></i>ATS Optimized</span>
          <button onclick="downloadPDF()" class="btn btn-success btn-sm"><i class="fas fa-download me-1"></i>Download PDF</button>
        </div>
      </div>
    </div>
    <div class="preview-wrap">
      <div id="resumePreview" class="tpl-modern">
        <div style="text-align:center;padding:80px 20px;color:#94a3b8;">
          <i class="fas fa-file-alt" style="font-size:3rem;margin-bottom:16px;display:block;"></i>
          Fill in your details and click Preview
        </div>
      </div>
    </div>
  </div>
</div>
</div>
<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
const ats=['python','java','php','mysql','html','css','javascript','sql','react','nodejs','bootstrap','git','linux','mongodb','django','aws','machine learning','data analysis','communication','teamwork','leadership','c++','typescript','docker'];
let curTpl='modern';
function g(id){return document.getElementById(id).value.trim();}
function esc(s){const d=document.createElement('div');d.textContent=s;return d.innerHTML;}
function setTemplate(tpl,el){
  curTpl=tpl;
  document.querySelectorAll('.tpl-card').forEach(c=>c.classList.remove('active'));
  el.classList.add('active');
  const names={'modern':'Modern Template','classic':'Classic Template','minimal':'Minimal Template','creative':'Creative Template'};
  document.getElementById('tplBadge').textContent=names[tpl];
  updatePreview();
}
function buildSkills(skills,tplClass){
  if(!skills) return '';
  return skills.split(',').map(s=>{
    const sl=s.trim(); if(!sl) return '';
    const isAts=ats.includes(sl.toLowerCase());
    if(tplClass==='tpl-creative'){return `<span class="skill-chip-s">${esc(sl)}</span>`;}
    return `<span class="skill-chip">${esc(sl)}${isAts&&tplClass!=='tpl-classic'?'<span class="ats-ok">ATS</span>':''}</span>`;
  }).join('');
}
function updatePreview(){
  const name=g('r_name'),title=g('r_title'),email=g('r_email'),phone=g('r_phone'),linkedin=g('r_linkedin'),github=g('r_github');
  const obj=g('r_objective'),edu=g('r_education'),skills=g('r_skills'),exp=g('r_experience');
  const proj=g('r_projects'),cert=g('r_certifications'),extra=g('r_extracurriculars');
  const prev=document.getElementById('resumePreview');
  prev.className='tpl-'+curTpl;

  if(curTpl==='creative'){
    let sidebar=`<div class="sidebar">
      <div class="r-name">${esc(name)||'Your Name'}</div>
      ${title?`<div class="r-title-s">${esc(title)}</div>`:''}
      <div class="s-sec">Contact</div>
      ${email?`<div style="font-size:10px;color:rgba(255,255,255,0.8);margin-bottom:3px;">📧 ${esc(email)}</div>`:''}
      ${phone?`<div style="font-size:10px;color:rgba(255,255,255,0.8);margin-bottom:3px;">📞 ${esc(phone)}</div>`:''}
      ${linkedin?`<div style="font-size:10px;color:rgba(255,255,255,0.8);margin-bottom:3px;">🔗 ${esc(linkedin)}</div>`:''}
      ${github?`<div style="font-size:10px;color:rgba(255,255,255,0.8);margin-bottom:3px;">💻 ${esc(github)}</div>`:''}
      ${skills?`<div class="s-sec">Skills</div><div>${buildSkills(skills,'tpl-creative')}</div>`:''}
      ${cert?`<div class="s-sec">Certifications</div><p style="font-size:10px;color:rgba(255,255,255,0.8);">${esc(cert).replace(/\n/g,'<br>')}</p>`:''}
    </div>`;
    let main=`<div class="main">
      ${obj?`<div class="r-sec">Profile</div><p>${esc(obj)}</p>`:''}
      ${edu?`<div class="r-sec">Education</div><p>${esc(edu).replace(/\n/g,'<br>')}</p>`:''}
      ${exp?`<div class="r-sec">Experience</div><p>${esc(exp).replace(/\n/g,'<br>')}</p>`:''}
      ${proj?`<div class="r-sec">Projects</div><p>${esc(proj).replace(/\n/g,'<br>')}</p>`:''}
      ${extra?`<div class="r-sec">Activities</div><p>${esc(extra).replace(/\n/g,'<br>')}</p>`:''}
    </div>`;
    prev.innerHTML=sidebar+main;
    return;
  }

  let html='';
  if(curTpl==='modern'){
    html+=`<div class="r-header"><div class="r-name">${esc(name)||'Your Name'}</div>${title?`<div class="r-title">${esc(title)}</div>`:''}<div class="r-contact">`;
    if(email) html+=`<span>📧 ${esc(email)}</span>`;
    if(phone) html+=`<span>📞 ${esc(phone)}</span>`;
    if(linkedin) html+=`<span>🔗 ${esc(linkedin)}</span>`;
    if(github) html+=`<span>💻 ${esc(github)}</span>`;
    html+=`</div></div>`;
  } else if(curTpl==='classic'){
    html+=`<div class="r-name">${esc(name)||'Your Name'}</div><div class="r-contact">`;
    if(email) html+=`${esc(email)} | `;
    if(phone) html+=`${esc(phone)} | `;
    if(linkedin) html+=esc(linkedin);
    html+=`</div>`;
    if(title) html+=`<div style="text-align:center;font-weight:700;margin-bottom:10px;">${esc(title)}</div>`;
  } else {
    html+=`<div class="r-name">${esc(name)||'Your Name'}</div><div class="r-contact">`;
    if(email) html+=`<span>📧 ${esc(email)}</span>`;
    if(phone) html+=`<span>📞 ${esc(phone)}</span>`;
    if(linkedin) html+=`<span>🔗 ${esc(linkedin)}</span>`;
    if(github) html+=`<span>💻 ${esc(github)}</span>`;
    html+=`</div>`;
    if(title) html+=`<div style="font-weight:600;color:var(--primary);margin-bottom:12px;">${esc(title)}</div>`;
  }
  if(obj) html+=`<div class="r-sec">Professional Summary</div><p>${esc(obj)}</p>`;
  if(edu) html+=`<div class="r-sec">Education</div><p>${esc(edu).replace(/\n/g,'<br>')}</p>`;
  if(skills) html+=`<div class="r-sec">Technical Skills</div><div>${buildSkills(skills,'tpl-'+curTpl)}</div>`;
  if(exp) html+=`<div class="r-sec">Experience</div><p>${esc(exp).replace(/\n/g,'<br>')}</p>`;
  if(proj) html+=`<div class="r-sec">Projects</div><p>${esc(proj).replace(/\n/g,'<br>')}</p>`;
  if(cert) html+=`<div class="r-sec">Certifications</div><p>${esc(cert).replace(/\n/g,'<br>')}</p>`;
  if(extra) html+=`<div class="r-sec">Extracurricular Activities</div><p>${esc(extra).replace(/\n/g,'<br>')}</p>`;
  prev.innerHTML=html;
}
function downloadPDF(){
  updatePreview();
  const name=g('r_name')||'resume';
  html2pdf().set({margin:0.4,filename:name+'_Resume.pdf',image:{type:'jpeg',quality:0.98},html2canvas:{scale:2},jsPDF:{unit:'in',format:'a4',orientation:'portrait'}}).from(document.getElementById('resumePreview')).save();
}

function downloadDOCX(){
  updatePreview();
  const name=g('r_name')||'Resume';
  const email=g('r_email')||'';
  const phone=g('r_phone')||'';
  const edu=g('r_education')||'';
  const skills=g('r_skills')||'';
  const exp=g('r_experience')||'';
  const proj=g('r_projects')||'';
  const cert=g('r_certifications')||'';
  const extra=g('r_extracurriculars')||'';

  let content=`<html xmlns:o='urn:schemas-microsoft-com:office:office' xmlns:w='urn:schemas-microsoft-com:office:word' xmlns='http://www.w3.org/TR/REC-html40'>
  <head><meta charset='utf-8'><title>${name} Resume</title>
  <style>
    body{font-family:Calibri,sans-serif;font-size:11pt;margin:1in;color:#1a1a1a;}
    h1{font-size:20pt;font-weight:bold;margin-bottom:4px;color:#0284c7;}
    .contact{font-size:10pt;color:#555;margin-bottom:16px;}
    h2{font-size:11pt;font-weight:bold;text-transform:uppercase;letter-spacing:1px;border-bottom:1px solid #0284c7;color:#0284c7;padding-bottom:3px;margin:14px 0 6px;}
    p{font-size:10.5pt;margin:3px 0;line-height:1.5;}
  </style></head><body>
  <h1>${name}</h1>
  <div class="contact">${email}${phone?' | '+phone:''}</div>`;

  if(edu) content+=`<h2>Education</h2><p>${edu.replace(/\n/g,'<br>')}</p>`;
  if(skills) content+=`<h2>Skills</h2><p>${skills}</p>`;
  if(exp) content+=`<h2>Experience</h2><p>${exp.replace(/\n/g,'<br>')}</p>`;
  if(proj) content+=`<h2>Projects</h2><p>${proj.replace(/\n/g,'<br>')}</p>`;
  if(cert) content+=`<h2>Certifications</h2><p>${cert.replace(/\n/g,'<br>')}</p>`;
  if(extra) content+=`<h2>Extracurricular Activities</h2><p>${extra.replace(/\n/g,'<br>')}</p>`;
  content+=`</body></html>`;

  const blob=new Blob(['\ufeff',content],{type:'application/msword'});
  const url=URL.createObjectURL(blob);
  const a=document.createElement('a');
  a.href=url; a.download=name.replace(/\s+/g,'_')+'_Resume.docx';
  document.body.appendChild(a); a.click();
  document.body.removeChild(a); URL.revokeObjectURL(url);
}

function analyzeCreated(){
  updatePreview();
  // Collect all form data and submit to analyze
  const form=document.createElement('form');
  form.method='POST';
  form.action='resume_form.php';
  const fields={
    name:g('r_name'), email:g('r_email'), phone:g('r_phone'),
    education:g('r_education'), skills:g('r_skills'),
    experience:g('r_experience'), projects:g('r_projects'),
    certifications:g('r_certifications'), extracurriculars:g('r_extracurriculars'),
    job_category:'it'
  };
  for(const[k,v] of Object.entries(fields)){
    const inp=document.createElement('input');
    inp.type='hidden'; inp.name=k; inp.value=v||'';
    form.appendChild(inp);
  }
  document.body.appendChild(form);
  form.submit();
}

window.onload=()=>{if(document.getElementById('r_name').value) updatePreview();}
window.addEventListener('scroll',()=>document.getElementById('mainNav').classList.toggle('scrolled',window.scrollY>50));
</script>
</body></html>
