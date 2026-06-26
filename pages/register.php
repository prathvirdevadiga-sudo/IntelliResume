<?php
session_start(); include '../includes/db.php'; $error=''; $success='';
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=trim($_POST['name']); $email=trim($_POST['email']);
    $pw=$_POST['password']; $cpw=$_POST['confirm_password'];
    $sq=trim($_POST['secret_question']??'');
    $sa=strtolower(trim($_POST['secret_answer']??''));
    if(strlen($pw)<8) $error='Password must be at least 8 characters.';
    elseif(!preg_match('/[A-Za-z]/',$pw)) $error='Password must contain at least one letter.';
    elseif(!preg_match('/[0-9]/',$pw)) $error='Password must contain at least one number.';
    elseif(!preg_match('/[\W_]/',$pw)) $error='Password must contain at least one special character (e.g. @, #, $).';
    elseif($pw!==$cpw) $error='Passwords do not match.';
    elseif(empty($sq)) $error='Please select a secret question.';
    elseif(strlen($sa)<2) $error='Please enter your secret answer.';
    else{
        $em=mysqli_real_escape_string($conn,$email);
        if(mysqli_fetch_assoc(mysqli_query($conn,"SELECT id FROM users WHERE email='$em'"))) $error='Email already registered.';
        else{
            $hash=password_hash($pw,PASSWORD_BCRYPT);
            $nm=mysqli_real_escape_string($conn,$name);
            $sqe=mysqli_real_escape_string($conn,$sq);
            $sae=mysqli_real_escape_string($conn,$sa);
            // Add secret_question & secret_answer columns if not exist
            mysqli_query($conn,"ALTER TABLE users ADD COLUMN IF NOT EXISTS secret_question VARCHAR(255) DEFAULT NULL");
            mysqli_query($conn,"ALTER TABLE users ADD COLUMN IF NOT EXISTS secret_answer VARCHAR(255) DEFAULT NULL");
            mysqli_query($conn,"INSERT INTO users(name,email,password,role,secret_question,secret_answer)VALUES('$nm','$em','$hash','user','$sqe','$sae')");
            header("Location: login.php?registered=1"); exit();
        }
    }
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Register — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;}html,body{height:100%;overflow:auto;}
[data-theme="dark"] body{background:#040d1a;}[data-theme="light"] body{background:#f0f9ff;}
.auth-bg{position:fixed;inset:0;z-index:0;}
.orb{position:absolute;border-radius:50%;filter:blur(70px);animation:orbFloat 9s ease-in-out infinite;}
.orb1{width:280px;height:280px;background:rgba(14,165,233,0.15);top:-60px;right:-40px;}
.orb2{width:200px;height:200px;background:rgba(16,185,129,0.1);bottom:20px;left:-30px;animation-delay:4s;}
@keyframes orbFloat{0%,100%{transform:translate(0,0);}50%{transform:translate(14px,-14px);}}
.auth-wrap{position:relative;z-index:10;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:40px 16px;}
.card{width:100%;max-width:460px;background:var(--card);border:1px solid var(--card-border);border-radius:24px;padding:36px 32px;box-shadow:0 24px 70px rgba(0,0,0,0.3);}
[data-theme="light"] .card{background:rgba(255,255,255,0.95);border-color:#bae6fd;}
.brand{display:flex;align-items:center;justify-content:center;gap:8px;margin-bottom:6px;text-decoration:none;}
.bi{width:36px;height:36px;background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:10px;display:flex;align-items:center;justify-content:center;}
.bi i{color:#fff;font-size:0.95rem;}
.bn{font-size:1.15rem;font-weight:800;color:var(--primary);}
.bn span{color:var(--text);}
.ttl{font-size:1.3rem;font-weight:800;color:var(--text);text-align:center;margin-bottom:3px;}
.sub{font-size:0.82rem;color:var(--text-muted);text-align:center;margin-bottom:20px;}
.fg{position:relative;margin-bottom:14px;}
.fg label{font-size:0.76rem;font-weight:700;color:var(--text-muted);display:flex;align-items:center;gap:5px;margin-bottom:5px;text-transform:uppercase;letter-spacing:0.4px;}
.fi{width:100%;background:var(--bg2);border:1.5px solid var(--card-border);border-radius:12px;padding:11px 14px;color:var(--text);font-size:0.88rem;font-family:inherit;transition:all 0.2s;outline:none;}
[data-theme="light"] .fi{background:#f0f9ff;border-color:#bae6fd;color:#0c2340;}
.fi:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(14,165,233,0.1);}
.sbtn{width:100%;padding:13px;border-radius:12px;border:none;background:linear-gradient(135deg,#0ea5e9,#0284c7);color:#fff;font-size:0.92rem;font-weight:700;cursor:pointer;transition:all 0.25s;display:flex;align-items:center;justify-content:center;gap:8px;margin-top:4px;}
.sbtn:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(14,165,233,0.4);}
.ft{text-align:center;margin-top:14px;font-size:0.82rem;color:var(--text-muted);}
.ft a{color:var(--primary);font-weight:700;text-decoration:none;}
.err{padding:10px 14px;border-radius:10px;font-size:0.83rem;margin-bottom:14px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);color:#ef4444;display:flex;align-items:center;gap:8px;}
.sec-box{background:rgba(139,92,246,0.08);border:1px solid rgba(139,92,246,0.2);border-radius:12px;padding:14px;margin-bottom:14px;}
.sec-box .sec-title{font-size:0.75rem;font-weight:700;color:#8b5cf6;text-transform:uppercase;letter-spacing:0.4px;margin-bottom:10px;display:flex;align-items:center;gap:6px;}
</style>
</head><body>
<div class="auth-bg"><div class="orb orb1"></div><div class="orb orb2"></div></div>
<div class="auth-wrap">
  <div class="card">
    <a href="index.php" class="brand"><div class="bi"><i class="fas fa-brain"></i></div><div class="bn">Intelli<span>Resume</span></div></a>
    <div class="ttl">Create Account</div>
    <div class="sub">Join IntelliResume — analyze & improve your resume</div>
    <?php if($error): ?><div class="err"><i class="fas fa-exclamation-circle"></i><?=$error?></div><?php endif; ?>
    <form method="POST">
      <div class="fg">
        <label><i class="fas fa-user"></i> Full Name</label>
        <input type="text" name="name" class="fi" placeholder="Your full name" required>
      </div>
      <div class="fg">
        <label><i class="fas fa-envelope"></i> Email Address</label>
        <input type="email" name="email" class="fi" placeholder="you@email.com" required>
      </div>
      <div class="fg">
        <label><i class="fas fa-lock"></i> Password</label>
        <input type="password" name="password" class="fi" placeholder="Min 8 chars, letter + number + special" required>
      </div>
      <div class="fg">
        <label><i class="fas fa-lock"></i> Confirm Password</label>
        <input type="password" name="confirm_password" class="fi" placeholder="Repeat your password" required>
      </div>

      <!-- SECRET QUESTION SECURITY -->
      <div class="sec-box">
        <div class="sec-title"><i class="fas fa-shield-alt"></i> Security Question (for password recovery)</div>
        <div class="fg" style="margin-bottom:10px;">
          <label><i class="fas fa-question-circle"></i> Secret Question</label>
          <select name="secret_question" class="fi" required>
            <option value="">-- Select a question --</option>
            <option>What is your mother's maiden name?</option>
            <option>What was your first pet's name?</option>
            <option>What is your childhood nickname?</option>
            <option>What city were you born in?</option>
            <option>What was the name of your first school?</option>
            <option>What is your favourite teacher's name?</option>
          </select>
        </div>
        <div class="fg" style="margin-bottom:0;">
          <label><i class="fas fa-key"></i> Your Answer</label>
          <input type="text" name="secret_answer" class="fi" placeholder="Type your answer (case-insensitive)" required>
        </div>
      </div>

      <button type="submit" class="sbtn"><i class="fas fa-user-plus"></i> Create Account</button>
    </form>
    <div class="ft">Already have an account? <a href="login.php">Sign In</a></div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
