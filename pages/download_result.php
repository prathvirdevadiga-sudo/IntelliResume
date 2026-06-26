<?php
include '../includes/auth.php';
include '../includes/db.php';
include '../includes/analyzer.php';

$user_id = $_SESSION['user_id'];
$id = intval($_GET['id'] ?? 0);

$resume = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM resumes WHERE id='$id' AND user_id='$user_id'"));
if (!$resume) { header("Location: dashboard.php"); exit(); }

$data         = json_decode($resume['resume_data'] ?? '{}', true) ?? [];
$score        = $resume['score'];
$missing      = json_decode($resume['missing_skills'] ?? '{}', true) ?? [];
$career_goals = json_decode($resume['career_goals'] ?? '[]', true) ?? [];
$category     = $resume['job_category'] ?? 'it';
$catLabel     = getCategoryLabel($category);
$date         = date('d M Y, h:i A', strtotime($resume['submitted_at']));
$name         = $data['name'] ?? 'Candidate';
$email        = $data['email'] ?? '';
$phone        = $data['phone'] ?? '';

$skills_q   = mysqli_query($conn, "SELECT * FROM skills WHERE resume_id='$id'");
$mistakes_q = mysqli_query($conn, "SELECT * FROM mistake_roster WHERE resume_id='$id' ORDER BY FIELD(severity,'high','medium','low')");

$sc_label = $score >= 70 ? 'Excellent' : ($score >= 40 ? 'Needs Improvement' : 'Revamp Needed');

// Score breakdown
$sections = ['Personal Info'=>10,'Education'=>15,'Skills'=>25,'Experience'=>20,'Projects'=>15,'Certifications'=>10,'Extracurriculars'=>5];
$breakdown = '';
foreach ($sections as $sec => $max) {
    if ($sec == 'Skills') $has = count(array_filter(explode(',', $data['skills'] ?? ''))) >= 5;
    elseif ($sec == 'Personal Info') $has = !empty($data['name']) && !empty($data['email']) && !empty($data['phone']);
    else $has = !empty($data[strtolower(str_replace(' ', '_', $sec))]);
    $pts = $has ? $max : 0;
    $breakdown .= "        <tr><td style='padding:6px 10px;border:1px solid #ccc;'>$sec</td><td style='padding:6px 10px;border:1px solid #ccc;text-align:center;'>$pts / $max</td><td style='padding:6px 10px;border:1px solid #ccc;text-align:center;'>".($has ? '✔ Present' : '✘ Missing')."</td></tr>\n";
}

// Skills
$skills_list = '';
while ($sk = mysqli_fetch_assoc($skills_q)) {
    $skills_list .= htmlspecialchars($sk['skill_name']) . ' (' . $sk['skill_score'] . 'pts), ';
}
$skills_list = rtrim($skills_list, ', ') ?: 'None detected';

// Missing skills
$req  = implode(', ', $missing['required'] ?? []) ?: 'None';
$rec  = implode(', ', $missing['recommended'] ?? []) ?: 'None';

// Career goals
$goals = implode(', ', $career_goals) ?: 'Not available';

// Mistakes
$mistakes_html = '';
while ($m = mysqli_fetch_assoc($mistakes_q)) {
    $sev = strtoupper($m['severity']);
    $mistakes_html .= "        <tr><td style='padding:6px 10px;border:1px solid #ccc;'>{$m['section']}</td><td style='padding:6px 10px;border:1px solid #ccc;'>" . htmlspecialchars($m['mistake']) . "</td><td style='padding:6px 10px;border:1px solid #ccc;text-align:center;'>$sev</td></tr>\n";
}
if (!$mistakes_html) $mistakes_html = "<tr><td colspan='3' style='padding:6px 10px;border:1px solid #ccc;text-align:center;'>✔ No major mistakes found!</td></tr>";

// Build HTML that Word can open as .doc
$html = <<<HTML
<html xmlns:o='urn:schemas-microsoft-com:office:office'
      xmlns:w='urn:schemas-microsoft-com:office:word'
      xmlns='http://www.w3.org/TR/REC-html40'>
<head>
<meta charset='UTF-8'>
<meta name=ProgId content=Word.Document>
<meta name=Generator content='Microsoft Word 11'>
<meta name=Originator content='Microsoft Word 11'>
<!--[if gte mso 9]>
<xml><w:WordDocument><w:View>Print</w:View><w:Zoom>90</w:Zoom></w:WordDocument></xml>
<![endif]-->
<style>
  body { font-family: Calibri, Arial, sans-serif; font-size: 12pt; color: #1e293b; margin: 40px; }
  h1   { font-size: 22pt; color: #0284c7; border-bottom: 2px solid #0284c7; padding-bottom: 6px; }
  h2   { font-size: 14pt; color: #0369a1; margin-top: 24px; margin-bottom: 8px; border-left: 4px solid #0ea5e9; padding-left: 10px; }
  table{ border-collapse: collapse; width: 100%; margin-bottom: 16px; }
  th   { background: #0ea5e9; color: #fff; padding: 8px 10px; border: 1px solid #0284c7; text-align: left; }
  td   { font-size: 11pt; }
  .score-box { background: #f0f9ff; border: 2px solid #0ea5e9; border-radius: 8px; padding: 16px 24px; display: inline-block; margin-bottom: 16px; }
  .score-num  { font-size: 36pt; font-weight: bold; color: #0284c7; }
  .label      { font-size: 10pt; color: #64748b; }
  .footer     { margin-top: 40px; font-size: 9pt; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
</style>
</head>
<body>
<h1>&#129504; IntelliResume — ATS Analysis Report</h1>
<p class='label'>Generated: $date &nbsp;|&nbsp; Category: $catLabel</p>

<h2>Candidate Information</h2>
<table>
  <tr><th>Field</th><th>Details</th></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Full Name</td><td style='padding:6px 10px;border:1px solid #ccc;'>$name</td></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Email</td><td style='padding:6px 10px;border:1px solid #ccc;'>$email</td></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Phone</td><td style='padding:6px 10px;border:1px solid #ccc;'>$phone</td></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Job Category</td><td style='padding:6px 10px;border:1px solid #ccc;'>$catLabel</td></tr>
</table>

<h2>ATS Score</h2>
<div class='score-box'>
  <div class='score-num'>$score / 100</div>
  <div class='label'>$sc_label</div>
</div>

<h2>Score Breakdown by Section</h2>
<table>
  <tr><th>Section</th><th>Score</th><th>Status</th></tr>
$breakdown
</table>

<h2>Skills Detected</h2>
<p>$skills_list</p>

<h2>Missing Skills</h2>
<table>
  <tr><th>Type</th><th>Skills</th></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Required (Missing)</td><td style='padding:6px 10px;border:1px solid #ccc;'>$req</td></tr>
  <tr><td style='padding:6px 10px;border:1px solid #ccc;'>Recommended to Add</td><td style='padding:6px 10px;border:1px solid #ccc;'>$rec</td></tr>
</table>

<h2>Career Goal Suggestions</h2>
<p>$goals</p>

<h2>Mistakes &amp; Recommendations</h2>
<table>
  <tr><th>Section</th><th>Issue</th><th>Severity</th></tr>
$mistakes_html
</table>

<div class='footer'>IntelliResume Pro &mdash; Sri Bhuvanendra College, Karkala &nbsp;|&nbsp; &copy; 2026</div>
</body>
</html>
HTML;

// Force download as .doc
$filename = 'IntelliResume_Report_' . preg_replace('/[^a-zA-Z0-9]/', '_', $name) . '_' . date('Ymd') . '.doc';
header('Content-Type: application/msword');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-cache, no-store, must-revalidate');
echo $html;
exit();
