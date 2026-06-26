<?php
session_start(); include '../includes/db.php'; $error='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $email=trim($_POST['email']); $pw=$_POST['password'];
    $em=mysqli_real_escape_string($conn,$email);
    $u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE email='$em'"));
    if($u && password_verify($pw,$u['password'])){
        $_SESSION['user_id']=$u['id'];
        $_SESSION['user_name']=$u['name'];
        $_SESSION['user_role']=$u['role'];
        if($u['role']=='admin') header("Location: ../admin/admin_dashboard.php");
        else header("Location: dashboard.php");
        exit();
    } else $error='Invalid email or password.';
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Login — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;}html,body{height:100%;overflow:hidden;}
[data-theme="dark"] body{background:#040d1a;}[data-theme="light"] body{background:#f0f9ff;}
.auth-bg{position:fixed;inset:0;z-index:0;}canvas{position:absolute;inset:0;width:100%;height:100%;}
.orb{position:absolute;border-radius:50%;filter:blur(80px);animation:orbFloat 9s ease-in-out infinite;}
.orb1{width:320px;height:320px;background:rgba(14,165,233,0.18);top:-80px;left:-80px;}
.orb2{width:220px;height:220px;background:rgba(6,182,212,0.12);bottom:40px;right:-40px;animation-delay:3.5s;}
@keyframes orbFloat{0%,100%{transform:translate(0,0);}50%{transform:translate(18px,-18px);}}
.auth-wrap{position:relative;z-index:10;height:100vh;display:grid;grid-template-columns:1fr 1fr;overflow:hidden;}
@media(max-width:768px){.auth-wrap{grid-template-columns:1fr;}.auth-left{display:none!important;}}
.auth-left{display:flex;flex-direction:column;justify-content:center;padding:60px;background:linear-gradient(135deg,rgba(14,165,233,0.08),rgba(6,182,212,0.04));}
.left-badge{background:rgba(14,165,233,0.12);border:1px solid rgba(14,165,233,0.25);color:#0ea5e9;padding:6px 16px;border-radius:50px;font-size:0.78rem;font-weight:700;margin-bottom:28px;display:inline-flex;align-items:center;gap:6px;}
.dot{width:7px;height:7px;border-radius:50%;background:#10b981;animation:blink 1.4s infinite;}
@keyframes blink{0%,100%{opacity:1;}50%{opacity:0.3;}}
.left-title{font-size:2.4rem;font-weight:800;color:var(--text);line-height:1.2;margin-bottom:16px;}
.left-title span{background:linear-gradient(135deg,#0ea5e9,#06b6d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.left-sub{color:var(--text-muted);font-size:0.92rem;line-height:1.7;margin-bottom:32px;}
.fp{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.fp-icon{width:34px;height:34px;border-radius:10px;display:flex;align-items:center;justify-content:center;}
.fp-text{font-size:0.84rem;color:var(--text-muted);}
.auth-right{display:flex;align-items:center;justify-content:center;padding:30px;}
.card{width:100%;max-width:390px;background:var(--card);border:1px solid var(--card-border);border-radius:24px;padding:36px 32px;box-shadow:0 24px 70px rgba(0,0,0,0.3);animation:sIn 0.55s cubic-bezier(0.34,1.56,0.64,1) both;}
[data-theme="light"] .card{background:rgba(255,255,255,0.95);border-color:#bae6fd;}
@keyframes sIn{from{opacity:0;transform:translateX(30px);}to{opacity:1;transform:translateX(0);}}
.brand{display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:6px;text-decoration:none;}
.bi{width:36px;height:36px;background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:10px;display:flex;align-items:center;justify-content:center;}
.bi i{color:#fff;font-size:0.95rem;}
.bn{font-size:1.15rem;font-weight:800;color:var(--primary);}
.bn span{color:var(--text);}
.ttl{font-size:1.35rem;font-weight:800;color:var(--text);text-align:center;margin-bottom:3px;}
.sub{font-size:0.82rem;color:var(--text-muted);text-align:center;margin-bottom:22px;}
.fg{position:relative;margin-bottom:16px;}
.fg label{font-size:0.76rem;font-weight:700;color:var(--text-muted);display:flex;align-items:center;gap:5px;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.4px;}
.fi{width:100%;background:var(--bg2);border:1.5px solid var(--card-border);border-radius:12px;padding:11px 40px 11px 14px;color:var(--text);font-size:0.88rem;font-family:inherit;transition:all 0.2s;outline:none;}
[data-theme="light"] .fi{background:#f0f9ff;border-color:#bae6fd;color:#0c2340;}
.fi:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,0.1);}
.fii{position:absolute;right:12px;top:66%;transform:translateY(-50%);color:var(--text-muted);font-size:0.82rem;cursor:pointer;}
.sbtn{width:100%;padding:13px;border-radius:12px;border:none;background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;font-size:0.92rem;font-weight:700;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:4px;}
.sbtn:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(14,165,233,0.4);}
.ft{text-align:center;margin-top:16px;font-size:0.82rem;color:var(--text-muted);}
.ft a{color:var(--primary);font-weight:700;text-decoration:none;}
.hr{border:none;border-top:1px solid var(--card-border);margin:16px 0;}
.err{padding:10px 14px;border-radius:10px;font-size:0.83rem;margin-bottom:14px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#ef4444;display:flex;align-items:center;gap:8px;}
.fl{font-size:0.75rem;color:var(--primary);text-decoration:none;font-weight:600;}
.tbtn{position:fixed;top:16px;right:16px;z-index:999;background:var(--card);border:1px solid var(--card-border);color:var(--text);border-radius:10px;padding:8px 14px;font-size:0.78rem;cursor:pointer;font-weight:600;}
</style>
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
</head><body>
<div class="auth-bg">
  <canvas id="cv"></canvas>
  <div class="orb orb1"></div><div class="orb orb2"></div>
</div>
<button class="tbtn" onclick="toggleT()" id="tb">☀️</button>
<div class="auth-wrap">
  <div class="auth-left">
    <div class="left-badge"><div class="dot"></div>ATS Resume Intelligence</div>
    <div class="left-title">Welcome Back to<br><span>IntelliResume</span></div>
    <p class="left-sub">Your AI-powered resume analyzer. Track progress, detect skill gaps and land your dream job.</p>
    <div class="fp"><div class="fp-icon" style="background:rgba(14,165,233,0.12);"><i class="fas fa-chart-bar" style="color:#0ea5e9;"></i></div><div class="fp-text">Real-time ATS Score Analysis</div></div>
    <div class="fp"><div class="fp-icon" style="background:rgba(16,185,129,0.12);"><i class="fas fa-tools" style="color:#10b981;"></i></div><div class="fp-text">Missing Skills Detection</div></div>
    <div class="fp"><div class="fp-icon" style="background:rgba(245,158,11,0.12);"><i class="fas fa-file-alt" style="color:#f59e0b;"></i></div><div class="fp-text">Professional Resume Builder</div></div>
  </div>
  <div class="auth-right">
    <div class="card">
      <a href="index.php" class="brand"><div class="bi"><i class="fas fa-brain"></i></div><div class="bn">Intelli<span>Resume</span></div></a>
      <div class="ttl">Welcome Back</div>
      <div class="sub">Sign in to continue your journey</div>
      <?php if($error): ?><div class="err"><i class="fas fa-exclamation-circle"></i><?=$error?></div><?php endif; ?>
      <form method="POST">
        <div class="fg">
          <label><i class="fas fa-envelope"></i> Email Address</label>
          <input type="email" name="email" class="fi" placeholder="you@email.com" required>
          <i class="fas fa-envelope fii"></i>
        </div>
        <div class="fg">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px;">
            <label style="margin:0;font-size:0.76rem;font-weight:700;color:var(--text-muted);display:flex;align-items:center;gap:5px;text-transform:uppercase;letter-spacing:0.4px;"><i class="fas fa-lock"></i> Password</label>
            <a href="forgot_password.php" class="fl">Forgot?</a>
          </div>
          <input type="password" name="password" id="pwd" class="fi" placeholder="Your password" required>
          <i class="fas fa-eye fii" id="ei" onclick="tp()"></i>
        </div>
        <button type="submit" class="sbtn"><i class="fas fa-sign-in-alt"></i> Sign In</button>
      </form>
      <hr class="hr">
      <div class="ft">Don't have an account? <a href="register.php">Register Free</a></div>
    </div>
  </div>
</div>
<script>
const cv=document.getElementById('cv'),cx=cv.getContext('2d');
cv.width=window.innerWidth;cv.height=window.innerHeight;
const pts=Array.from({length:50},()=>({x:Math.random()*cv.width,y:Math.random()*cv.height,r:Math.random()*1.5+0.5,vx:(Math.random()-0.5)*0.4,vy:(Math.random()-0.5)*0.4}));
function draw(){cx.clearRect(0,0,cv.width,cv.height);const dk=document.documentElement.getAttribute('data-theme')==='dark';pts.forEach(p=>{p.x+=p.vx;p.y+=p.vy;if(p.x<0||p.x>cv.width)p.vx*=-1;if(p.y<0||p.y>cv.height)p.vy*=-1;cx.beginPath();cx.arc(p.x,p.y,p.r,0,Math.PI*2);cx.fillStyle=dk?'rgba(14,165,233,0.35)':'rgba(14,165,233,0.2)';cx.fill();});pts.forEach((a,i)=>pts.slice(i+1).forEach(b=>{const d=Math.hypot(a.x-b.x,a.y-b.y);if(d<100){cx.beginPath();cx.moveTo(a.x,a.y);cx.lineTo(b.x,b.y);cx.strokeStyle=dk?`rgba(14,165,233,${0.12*(1-d/100)})`:`rgba(14,165,233,${0.07*(1-d/100)})`;cx.lineWidth=0.5;cx.stroke();}}));requestAnimationFrame(draw);}
draw();window.addEventListener('resize',()=>{cv.width=window.innerWidth;cv.height=window.innerHeight;});
function tp(){const p=document.getElementById('pwd'),e=document.getElementById('ei');p.type=p.type==='password'?'text':'password';e.className=p.type==='password'?'fas fa-eye fii':'fas fa-eye-slash fii';}
function toggleT(){const c=document.documentElement.getAttribute('data-theme'),n=c==='dark'?'light':'dark';document.documentElement.setAttribute('data-theme',n);localStorage.setItem('ir_theme',n);document.getElementById('tb').textContent=n==='dark'?'☀️':'🌙';}
document.getElementById('tb').textContent=document.documentElement.getAttribute('data-theme')==='dark'?'☀️':'🌙';
</script>
</body></html>
