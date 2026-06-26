<?php
include '../includes/auth.php'; include '../includes/db.php'; include '../includes/analyzer.php';
$uid=$_SESSION['user_id']; $uname=$_SESSION['user_name']??'User'; $error='';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_FILES['resume_file'])){
    $f=$_FILES['resume_file'];
    $ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
    if(!in_array($ext,['pdf','doc','docx'])) $error='Only PDF, DOC, DOCX allowed!';
    elseif($f['size']>5000000) $error='Max file size is 5MB!';
    else{
        if(!is_dir('../uploads/resumes/')) mkdir('../uploads/resumes/',0777,true);
        $fn=time().'_'.$uid.'.'.$ext;
        $path='../uploads/resumes/'.$fn;
        if(move_uploaded_file($f['tmp_name'],$path)){
            $cat=mysqli_real_escape_string($conn,$_POST['job_category']??'it');
            $fndb=mysqli_real_escape_string($conn,$fn);
            // Extract text from file
            $text=''; 
            if($ext==='pdf'){
                $raw=file_get_contents($path);
                preg_match_all('/\(([^\)]+)\)/',$raw,$m);
                $text=implode(' ',$m[1]);
            } elseif(in_array($ext,['docx'])){
                $zip=new ZipArchive();
                if($zip->open($path)===true){
                    $xml=$zip->getFromName('word/document.xml');
                    $text=strip_tags(str_replace(['</w:p>','</w:r>'],"\n",$xml));
                    $zip->close();
                }
            }
            // Parse extracted text into resume data
            $data=['name'=>$uname,'job_category'=>$cat,'skills'=>'','education'=>'','experience'=>'','projects'=>'','certifications'=>'','extracurriculars'=>'','phone'=>'','email'=>''];
            if($text){
                // Extract email
                if(preg_match('/[\w.\-]+@[\w.\-]+\.\w+/',$text,$em)) $data['email']=$em[0];
                // Extract phone
                if(preg_match('/[\+]?[\d\s\-\(\)]{10,14}/',$text,$ph)) $data['phone']=trim($ph[0]);
                // Extract skills (look for common keywords)
                $atsKW=['php','mysql','html','css','javascript','python','java','sql','react','nodejs','bootstrap','git','linux','mongodb','django','aws','typescript','docker','excel','c++','figma','photoshop','tally','nursing','teaching','matlab','jquery','wordpress','flutter','kotlin','swift','ms office','c#','ruby','r','scala'];
                $found=[];
                foreach($atsKW as $kw){ if(stripos($text,$kw)!==false) $found[]=$kw; }
                if($found) $data['skills']=implode(', ',$found);
                // Use full text for education/experience
                $data['education']=substr($text,0,500);
                $data['experience']=substr($text,0,400);
            }
            $rd=mysqli_real_escape_string($conn,json_encode($data));
            $rt=mysqli_real_escape_string($conn,substr($text,0,2000));
            // Check if resume_text column exists, insert accordingly
            $col_check=mysqli_query($conn,"SHOW COLUMNS FROM resumes LIKE 'resume_text'");
            if(mysqli_num_rows($col_check)>0){
                mysqli_query($conn,"INSERT INTO resumes(user_id,input_type,file_path,job_category,resume_data,resume_text,score)VALUES('$uid','upload','$fndb','$cat','$rd','$rt',0)");
            } else {
                mysqli_query($conn,"INSERT INTO resumes(user_id,input_type,file_path,job_category,resume_data,score)VALUES('$uid','upload','$fndb','$cat','$rd',0)");
            }
            $rid=mysqli_insert_id($conn);
            // Run full ATS analysis
            $res=analyzeResume($data,$rid,$uid,$conn);
            $sc=$res['score'];
            $missing=mysqli_real_escape_string($conn,json_encode($res['missing']??[]));
            $goals=mysqli_real_escape_string($conn,json_encode($res['career_goals']??[]));
            mysqli_query($conn,"UPDATE resumes SET score='$sc',missing_skills='$missing',career_goals='$goals' WHERE id='$rid'");
            mysqli_query($conn,"INSERT INTO resume_history(user_id,resume_id,score,job_category)VALUES('$uid','$rid','$sc','$cat')");
            // Go directly to full result page (same as analyze form)
            header("Location: resume_result.php?id=$rid"); exit();
        } else $error='Upload failed. Check folder permissions!';
    }
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Upload Resume — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<style>
[data-theme="dark"] body{background:#040d1a;}
[data-theme="light"] body{background:#f0f9ff;}
.upload-wrap{max-width:620px;margin:0 auto;padding:36px 16px 60px;}

.ubox{background:var(--card);border:1px solid var(--card-border);border-radius:22px;padding:40px 36px;animation:fadeUp 0.45s cubic-bezier(0.34,1.3,0.64,1) both;}
[data-theme="light"] .ubox{background:#fff;border-color:#bae6fd;}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}

/* Job category mini-grid inside upload */
.cat-mini{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:22px;}
@media(max-width:500px){.cat-mini{grid-template-columns:repeat(2,1fr);}}
.cm{border:2px solid var(--card-border);border-radius:12px;padding:12px 6px 10px;cursor:pointer;text-align:center;background:var(--bg2);transition:all 0.22s;position:relative;}
[data-theme="light"] .cm{background:#f8fafc;border-color:#e0e7ef;}
.cm input{position:absolute;opacity:0;}
.cm .ci{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 7px;}
.cm .cn{font-size:0.68rem;font-weight:700;color:var(--text-muted);}
[data-theme="light"] .cm .cn{color:#475569;}
.cm:hover,.cm.selected{border-color:var(--primary);background:rgba(14,165,233,0.06);}
.cm.selected .cn{color:var(--primary);}

/* Drop zone */
.dz{border:2px dashed var(--card-border);border-radius:16px;padding:44px 20px;text-align:center;cursor:pointer;transition:all 0.3s;background:var(--bg2);position:relative;}
[data-theme="light"] .dz{background:#f8fafc;border-color:#cbd5e1;}
.dz:hover,.dz.over{border-color:var(--primary);background:rgba(14,165,233,0.04);}
.dz.ready{border-color:#10b981;background:rgba(16,185,129,0.04);}
.dz-icon{font-size:2.8rem;color:var(--primary);margin-bottom:12px;display:block;transition:transform 0.3s;}
.dz:hover .dz-icon{transform:translateY(-5px);}
.dz h6{color:var(--text);font-weight:700;margin-bottom:5px;}
[data-theme="light"] .dz h6{color:#0c2340;}
.dz p{color:var(--text-muted);font-size:0.82rem;margin:0;}
.fname{margin-top:12px;color:#10b981;font-weight:700;font-size:0.88rem;display:none;}

.sub-btn{width:100%;padding:14px;border-radius:13px;border:none;background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;font-size:0.96rem;font-weight:700;cursor:pointer;transition:all 0.3s;display:flex;align-items:center;justify-content:center;gap:10px;margin-top:20px;position:relative;overflow:hidden;}
.sub-btn::after{content:'';position:absolute;inset:0;background:rgba(255,255,255,0.1);transform:translateX(-100%);transition:0.35s;}
.sub-btn:hover::after{transform:translateX(100%);}
.sub-btn:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(14,165,233,0.4);}
.sub-btn:disabled{opacity:0.6;cursor:not-allowed;transform:none;}

.info-row{display:flex;gap:10px;margin-top:16px;}
.info-item{flex:1;background:var(--bg2);border:1px solid var(--card-border);border-radius:11px;padding:12px 8px;text-align:center;}
[data-theme="light"] .info-item{background:#f0f9ff;border-color:#bae6fd;}
.info-item i{display:block;font-size:1.1rem;margin-bottom:4px;}
.info-item span{font-size:0.72rem;color:var(--text-muted);}
[data-theme="light"] .info-item span{color:#0369a1;}

.lov{display:none;position:fixed;inset:0;background:rgba(4,13,26,0.88);z-index:9999;align-items:center;justify-content:center;flex-direction:column;gap:14px;}
[data-theme="light"] .lov{background:rgba(240,249,255,0.9);}
.spin{width:54px;height:54px;border:4px solid rgba(14,165,233,0.2);border-top:4px solid #0ea5e9;border-radius:50%;animation:sp 0.75s linear infinite;}
@keyframes sp{to{transform:rotate(360deg);}}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>
<?php include '../includes/navbar.php'; ?>

<div class="lov" id="lov">
  <div class="spin"></div>
  <div style="color:var(--primary);font-weight:700;font-size:1rem;">Analyzing your resume...</div>
  <div style="color:var(--text-muted);font-size:0.82rem;">Calculating ATS score — please wait</div>
</div>

<div class="section-header">
  <div class="container">
    <h4><i class="fas fa-upload me-2" style="color:var(--primary);"></i>Upload Resume</h4>
    <p class="mb-0">Upload your PDF or DOCX — get instant ATS score, analytics & skill report</p>
  </div>
</div>

<div class="container">
<div class="upload-wrap">

  <?php if($error): ?>
  <div class="alert mb-4" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#ef4444;border-radius:12px;padding:12px 16px;">
    <i class="fas fa-exclamation-circle me-2"></i><?=$error?>
  </div>
  <?php endif; ?>

  <div class="ubox">
    <!-- Header -->
    <div class="text-center mb-4">
      <div style="width:60px;height:60px;background:rgba(14,165,233,0.12);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
        <i class="fas fa-cloud-upload-alt" style="font-size:1.6rem;color:var(--primary);"></i>
      </div>
      <h5 style="color:var(--text);font-weight:800;margin-bottom:4px;">Upload Your Resume</h5>
      <p style="color:var(--text-muted);font-size:0.84rem;margin:0;">Select job category → Upload file → Get full ATS report instantly</p>
    </div>

    <form method="POST" enctype="multipart/form-data" id="upForm">

      <!-- Job Category mini grid -->
      <div style="font-size:0.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.3px;margin-bottom:10px;">Select Job Category <span style="color:#ef4444;">*</span></div>
      <div class="cat-mini">
        <?php
        $cats=[
          ['it','fas fa-code','#0ea5e9','rgba(14,165,233,0.12)','IT / Software'],
          ['medical','fas fa-heartbeat','#ef4444','rgba(239,68,68,0.12)','Medical'],
          ['teaching','fas fa-chalkboard-teacher','#f59e0b','rgba(245,158,11,0.12)','Teaching'],
          ['finance','fas fa-chart-line','#10b981','rgba(16,185,129,0.12)','Finance'],
          ['marketing','fas fa-bullhorn','#8b5cf6','rgba(139,92,246,0.12)','Marketing'],
          ['engineering','fas fa-cogs','#06b6d4','rgba(6,182,212,0.12)','Engineering'],
          ['design','fas fa-paint-brush','#f97316','rgba(249,115,22,0.12)','Design'],
        ];
        foreach($cats as $c): ?>
        <label class="cm <?=$c[0]==='it'?'selected':''?>" id="ucm_<?=$c[0]?>" onclick="uSelCat('<?=$c[0]?>')">
          <input type="radio" name="job_category" value="<?=$c[0]?>" <?=$c[0]==='it'?'checked':''?>>
          <div class="ci" style="background:<?=$c[3]?>;"><i class="<?=$c[1]?>" style="color:<?=$c[2]?>;font-size:1rem;"></i></div>
          <div class="cn"><?=$c[4]?></div>
        </label>
        <?php endforeach; ?>
      </div>

      <!-- Drop Zone -->
      <div class="dz" id="dz" onclick="document.getElementById('rf').click()">
        <i class="fas fa-file-upload dz-icon"></i>
        <h6>Click or Drag & Drop</h6>
        <p>PDF, DOC, DOCX — Maximum 5MB</p>
        <div class="fname" id="fname"><i class="fas fa-check-circle me-1"></i><span id="fnameText"></span></div>
      </div>
      <input type="file" id="rf" name="resume_file" accept=".pdf,.doc,.docx" style="display:none;" required>

      <button type="submit" class="sub-btn" id="subBtn" disabled>
        <i class="fas fa-rocket"></i> Upload & Get ATS Score
      </button>
    </form>

    <!-- Info strip -->
    <div class="info-row">
      <div class="info-item"><i class="fas fa-bolt" style="color:var(--primary);"></i><span>Instant Score</span></div>
      <div class="info-item"><i class="fas fa-shield-alt" style="color:#10b981;"></i><span>Secure Upload</span></div>
      <div class="info-item"><i class="fas fa-chart-bar" style="color:#f59e0b;"></i><span>Full Analytics</span></div>
      <div class="info-item"><i class="fas fa-tools" style="color:#8b5cf6;"></i><span>Skill Gap</span></div>
    </div>
  </div>
</div>
</div>

<footer>&copy; 2026 IntelliResume — Sri Bhuvanendra College, Karkala</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/theme.js"></script>
<script>
function uSelCat(v){
  document.querySelectorAll('.cm').forEach(c=>c.classList.remove('selected'));
  document.getElementById('ucm_'+v).classList.add('selected');
  document.querySelector(`input[value="${v}"]`).checked=true;
}

const rf=document.getElementById('rf');
const dz=document.getElementById('dz');
const fn=document.getElementById('fname');
const ft=document.getElementById('fnameText');
const sb=document.getElementById('subBtn');

function setFile(file){
  if(!file) return;
  const ext=file.name.split('.').pop().toLowerCase();
  if(!['pdf','doc','docx'].includes(ext)){alert('Only PDF, DOC, DOCX allowed!');return;}
  if(file.size>5000000){alert('File too large! Max 5MB.');return;}
  ft.textContent=file.name;
  fn.style.display='block';
  dz.classList.add('ready');
  sb.disabled=false;
}

rf.addEventListener('change',()=>setFile(rf.files[0]));
dz.addEventListener('dragover',e=>{e.preventDefault();dz.classList.add('over');});
dz.addEventListener('dragleave',()=>dz.classList.remove('over'));
dz.addEventListener('drop',e=>{
  e.preventDefault();dz.classList.remove('over');
  const f=e.dataTransfer.files[0];
  if(f){const dt=new DataTransfer();dt.items.add(f);rf.files=dt.files;setFile(f);}
});

document.getElementById('upForm').addEventListener('submit',()=>{
  document.getElementById('lov').style.display='flex';
  sb.disabled=true;
  sb.innerHTML='<i class="fas fa-spinner fa-spin"></i> Analyzing...';
});

window.addEventListener('scroll',()=>document.getElementById('mainNav')?.classList.toggle('scrolled',window.scrollY>50));
</script>
</body></html>
