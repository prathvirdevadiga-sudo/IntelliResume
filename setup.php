<?php
include 'includes/db.php';

// Generate correct bcrypt hash for admin123
$hash = password_hash('admin123', PASSWORD_BCRYPT);

// Delete existing admin if any
mysqli_query($conn, "DELETE FROM users WHERE email='admin@intelliresume.com'");

// Insert fresh admin
$result = mysqli_query($conn, "INSERT INTO users (name, email, password, role) VALUES ('Admin', 'admin@intelliresume.com', '$hash', 'admin')");

if($result){
    echo "<h2 style='color:green;font-family:sans-serif;'>✅ Admin account created successfully!</h2>";
    echo "<p style='font-family:sans-serif;'>Email: <strong>admin@intelliresume.com</strong></p>";
    echo "<p style='font-family:sans-serif;'>Password: <strong>admin123</strong></p>";
    echo "<br><a href='pages/login.php' style='background:#0ea5e9;color:white;padding:12px 24px;border-radius:8px;text-decoration:none;font-family:sans-serif;font-weight:bold;'>→ Go to Login</a>";
} else {
    echo "<h2 style='color:red;font-family:sans-serif;'>❌ Error: ".mysqli_error($conn)."</h2>";
}
?>
