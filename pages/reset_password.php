<?php
session_start(); include '../includes/db.php'; $error=''; $success=''; $valid=false;
$token=$_GET['token']??''; $email=$_GET['email']??'';
if($token&&$email){
    $em=mysqli_real_escape_string($conn,$email); $tk=mysqli_real_escape_string($conn,$token);
    $r=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM password_resets WHERE email='$em' AND token='$tk'"));
    if($r) $valid=true; else $error='Invalid or expired link.';
}
if($_SERVER['REQUEST_METHOD']=='POST'&&$valid){
    $np=$_POST['password']; $cp=$_POST['confirm'];
    if(strlen($np)<6) $error='Minimum 6 characters required.';
    elseif($np!=$cp) $error='Passwords do not match.';
    else{
        $h=password_hash($np,PASSWORD_DEFAULT); $em=mysqli_real_escape_string($conn,$email);
        mysqli_query($conn,"UPDATE users SET password='$h' WHERE email='$em'");
        mysqli_query($conn,"DELETE FROM password_resets WHERE email='$em'");
        $success='Password reset! <a href="login.php" style="color:#7c3aed;font-weight:600;">Login now →</a>'; $valid=false;
    }
}
?>
<!DOCTYPE html><html lang="en" data-theme="dark"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Reset Password — IntelliResume</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../assets/css/style.css">
<script>const t=localStorage.getItem("ir_theme")||"dark";document.documentElement.setAttribute("data-theme",t);</script>
<script src="../assets/js/theme.js"></script>
</head><body>
<div class="auth-wrap"><div class="container">
<div class="auth-box au">
  <div class="text-center mb-4">
    <h5 style="color:white;font-weight:700;"><i class="fas fa-lock me-2" style="color:#7c3aed;"></i>Reset Password</h5>
  </div>
  <?php if($error): ?><div class="alert alert-danger mb-3"><?=$error?></div><?php endif; ?>
  <?php if($success): ?><div class="alert alert-success mb-3"><?=$success?></div><?php endif; ?>
  <?php if($valid): ?>
  <form method="POST">
    <div class="mb-3"><label class="form-label">New Password</label>
      <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required></div>
    <div class="mb-4"><label class="form-label">Confirm Password</label>
      <input type="password" name="confirm" class="form-control" placeholder="Repeat new password" required></div>
    <button type="submit" class="btn-p w-100" style="border-radius:12px;padding:12px;"><i class="fas fa-save me-2"></i>Reset Password</button>
  </form>
  <?php endif; ?>
  <div class="text-center mt-4"><a href="login.php" style="color:#7c3aed;font-size:0.85rem;text-decoration:none;"><i class="fas fa-arrow-left me-1"></i>Back to Login</a></div>
</div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
