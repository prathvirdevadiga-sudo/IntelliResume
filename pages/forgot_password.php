<?php
session_start();
include '../includes/db.php';
$error = '';
$success = '';
$step = $_SESSION['fp_step'] ?? 'email';

// FIX 5 handler: clear session when going back to try a different email
if (isset($_GET['clear'])) {
  session_unset();
  header("Location: forgot_password.php");
  exit();
}

// ── STEP 2: Verify secret answer ──
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['secret_answer'])) {

  // FIX 1: Get email from BOTH session AND hidden field (session alone can fail)
  $em = mysqli_real_escape_string($conn, $_SESSION['fp_email'] ?? $_POST['fp_email'] ?? '');
  $ans = strtolower(trim($_POST['secret_answer']));

  if (empty($em)) {
    session_unset();
    $error = 'Session expired. Please enter your email again.';
    $step = 'email';
  } else {
    $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='$em'"));

    // FIX 2: Normalize BOTH sides before comparing
    $stored_ans = strtolower(trim($u['secret_answer'] ?? ''));

    if ($u && $stored_ans !== '' && $stored_ans === $ans) {
      $check = mysqli_fetch_assoc(mysqli_query(
        $conn,
        "SELECT COUNT(*) as c FROM password_resets
                 WHERE email='$em' AND created_at > NOW() - INTERVAL 15 MINUTE"
      ));
      if ($check['c'] >= 3) {
        $error = 'Too many attempts. Please wait 15 minutes.';
        $step = 'secret';
      } else {
        mysqli_query($conn, "DELETE FROM password_resets WHERE email='$em'");
        $token = bin2hex(random_bytes(32));

        // FIX 3: Use PHP-calculated expires_at (avoids MySQL version issues)
        $expires = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        $ins = mysqli_query(
          $conn,
          "INSERT INTO password_resets(email,token,expires_at,created_at)
                     VALUES('$em','$token','$expires',NOW())"
        );

        if ($ins) {
          $_SESSION['fp_step'] = 'reset';
          header("Location: reset_password.php?token=$token&email=" . urlencode($em));
          exit();
        } else {
          $error = 'Database error: ' . mysqli_error($conn);
          $step = 'secret';
        }
      }
    } else {
      $error = 'Incorrect answer. Please try again.';
      $step = 'secret';
    }
  }
}

// ── STEP 1: Email lookup ──
elseif ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
  $email = trim($_POST['email']);
  $em = mysqli_real_escape_string($conn, $email);
  $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE email='$em'"));
  if ($u && !empty($u['secret_question'])) {
    $_SESSION['fp_email']    = $email;
    $_SESSION['fp_question'] = $u['secret_question'];
    $_SESSION['fp_step']     = 'secret';
    $step    = 'secret';
    $success = 'Email found! Answer your security question below.';
  } elseif ($u && empty($u['secret_question'])) {
    $error = 'This account has no security question set. Please contact admin.';
  } else {
    $error = 'No account found with this email.';
  }
}

$step     = $_SESSION['fp_step']     ?? 'email';
$question = $_SESSION['fp_question'] ?? '';
$fp_email = $_SESSION['fp_email']    ?? '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Forgot Password — IntelliResume</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
  <script>
    const t = localStorage.getItem("ir_theme") || "dark";
    document.documentElement.setAttribute("data-theme", t);
  </script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html,
    body {
      height: 100%;
    }

    [data-theme="dark"] body {
      background: #040d1a;
    }

    [data-theme="light"] body {
      background: #f0f9ff;
    }

    .auth-wrap {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 16px;
    }

    .card {
      width: 100%;
      max-width: 420px;
      background: var(--card);
      border: 1px solid var(--card-border);
      border-radius: 24px;
      padding: 36px 32px;
      box-shadow: 0 24px 70px rgba(0, 0, 0, 0.3);
    }

    [data-theme="light"] .card {
      background: #fff;
      border-color: #bae6fd;
    }

    .fg {
      margin-bottom: 16px;
    }

    .fg label {
      font-size: 0.76rem;
      font-weight: 700;
      color: var(--text-muted);
      display: flex;
      align-items: center;
      gap: 5px;
      margin-bottom: 5px;
      text-transform: uppercase;
      letter-spacing: 0.4px;
    }

    .fi {
      width: 100%;
      background: var(--bg2);
      border: 1.5px solid var(--card-border);
      border-radius: 12px;
      padding: 11px 14px;
      color: var(--text);
      font-size: 0.88rem;
      font-family: inherit;
      transition: all 0.2s;
      outline: none;
    }

    [data-theme="light"] .fi {
      background: #f0f9ff;
      border-color: #bae6fd;
      color: #0c2340;
    }

    .fi:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.1);
    }

    .sbtn {
      width: 100%;
      padding: 13px;
      border-radius: 12px;
      border: none;
      background: linear-gradient(135deg, #7c3aed, #6d28d9);
      color: #fff;
      font-size: 0.92rem;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.25s;
      margin-top: 4px;
    }

    .sbtn:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 28px rgba(124, 58, 237, 0.4);
    }

    .err {
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.83rem;
      margin-bottom: 14px;
      background: rgba(239, 68, 68, 0.1);
      border: 1px solid rgba(239, 68, 68, 0.25);
      color: #ef4444;
    }

    .suc {
      padding: 10px 14px;
      border-radius: 10px;
      font-size: 0.83rem;
      margin-bottom: 14px;
      background: rgba(16, 185, 129, 0.1);
      border: 1px solid rgba(16, 185, 129, 0.25);
      color: #10b981;
    }

    .step-badges {
      display: flex;
      justify-content: center;
      gap: 8px;
      margin-bottom: 20px;
    }

    .step-badge {
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.72rem;
      font-weight: 700;
    }

    .step-badge.active {
      background: rgba(124, 58, 237, 0.15);
      border: 1px solid rgba(124, 58, 237, 0.3);
      color: #7c3aed;
    }

    .step-badge.done {
      background: rgba(16, 185, 129, 0.12);
      border: 1px solid rgba(16, 185, 129, 0.25);
      color: #10b981;
    }

    .step-badge.pending {
      background: var(--bg2);
      border: 1px solid var(--card-border);
      color: var(--text-muted);
    }

    .q-box {
      background: rgba(124, 58, 237, 0.08);
      border: 1px solid rgba(124, 58, 237, 0.2);
      border-radius: 12px;
      padding: 12px 14px;
      margin-bottom: 16px;
      font-size: 0.88rem;
      color: var(--text);
      font-weight: 600;
    }
  </style>
</head>

<body>
  <div class="auth-wrap">
    <div class="card">
      <div class="text-center mb-3">
        <div style="width:60px;height:60px;background:rgba(124,58,237,0.12);border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
          <i class="fas fa-key" style="font-size:1.6rem;color:#7c3aed;"></i>
        </div>
        <h5 style="color:var(--text);font-weight:800;">Forgot Password?</h5>
        <p style="color:var(--text-muted);font-size:0.84rem;margin:0;">Verify your identity to reset password</p>
      </div>

      <div class="step-badges">
        <span class="step-badge <?= $step === 'email' ? 'active' : 'done' ?>"><i class="fas fa-envelope me-1"></i>Email</span>
        <span class="step-badge <?= $step === 'secret' ? 'active' : ($step === 'reset' ? 'done' : 'pending') ?>"><i class="fas fa-shield-alt me-1"></i>Security</span>
        <span class="step-badge <?= $step === 'reset' ? 'active' : 'pending' ?>"><i class="fas fa-lock me-1"></i>Reset</span>
      </div>

      <?php if ($error): ?><div class="err"><i class="fas fa-exclamation-circle me-2"></i><?= $error ?></div><?php endif; ?>
      <?php if ($success): ?><div class="suc"><i class="fas fa-check-circle me-2"></i><?= $success ?></div><?php endif; ?>

      <?php if ($step === 'email'): ?>
        <form method="POST">
          <div class="fg">
            <label><i class="fas fa-envelope"></i> Registered Email</label>
            <input type="email" name="email" class="fi" placeholder="you@email.com" required>
          </div>
          <button type="submit" class="sbtn"><i class="fas fa-arrow-right me-2"></i>Continue</button>
        </form>

      <?php elseif ($step === 'secret'): ?>
        <div class="q-box"><i class="fas fa-question-circle me-2" style="color:#7c3aed;"></i><?= htmlspecialchars($question) ?></div>
        <form method="POST">
          <!-- FIX 4: Pass email as hidden field — session alone is not reliable enough -->
          <input type="hidden" name="fp_email" value="<?= htmlspecialchars($fp_email) ?>">
          <div class="fg">
            <label><i class="fas fa-key"></i> Your Answer</label>
            <input type="text" name="secret_answer" class="fi" placeholder="Enter your answer" required autocomplete="off">
            <div style="font-size:0.75rem;color:var(--text-muted);margin-top:4px;">Answer is not case-sensitive</div>
          </div>
          <button type="submit" class="sbtn"><i class="fas fa-unlock me-2"></i>Verify & Reset Password</button>
        </form>
        <div class="text-center mt-3">
          <!-- FIX 5: Proper PHP-handled clear link instead of broken onclick session_unset() -->
          <a href="forgot_password.php?clear=1" style="color:#7c3aed;font-size:0.83rem;">← Try different email</a>
        </div>
      <?php endif; ?>

      <div class="text-center mt-4">
        <a href="login.php" style="color:var(--text-muted);font-size:0.83rem;text-decoration:none;"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>