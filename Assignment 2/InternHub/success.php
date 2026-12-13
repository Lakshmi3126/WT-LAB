<?php
session_start();
$data = $_SESSION['application'] ?? null;
if (!$data) { header('Location: index.php'); exit; }
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Application received | InternHub</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="success-body"><header class="topbar"><a class="brand" href="index.php"><span class="brand-mark">i</span> intern<span>hub</span></a><span class="top-note">APPLICATION STATUS</span></header>
<main class="success-wrap"><div class="success-card"><div class="success-icon">✓</div><div class="eyebrow muted">APPLICATION RECEIVED</div><h1>You’re on your way,<br><span><?=e($data['full_name'])?>.</span></h1><p>Your InternHub application has been submitted. Keep your application ID handy.</p><div class="application-id"><span>APPLICATION ID</span><strong><?=e($data['application_id'])?></strong></div>
<?php if (!empty($data['database_note'])): ?><p class="notice"><?=e($data['database_note'])?></p><?php endif; ?>
<div class="resume-success"><span>✓</span><div><strong>Resume uploaded successfully</strong><small><?=e($data['resume_name'])?></small></div></div>
<h3>Application snapshot</h3><div class="summary-grid"><div><small>EMAIL</small><strong><?=e($data['email'])?></strong></div><div><small>INTERESTED DOMAIN</small><strong><?=e($data['domain'])?></strong></div><div><small>EDUCATION</small><strong><?=e($data['degree'])?> · <?=e($data['department'])?></strong></div><div><small>CGPA</small><strong><?=e($data['cgpa'])?> / 10</strong></div><div><small>10th percentage</small><strong><?=e($data['percent10'])?>%</strong></div><div><small>12th percentage</small><strong><?=e($data['percent12'])?>%</strong></div></div>
<a class="submit-btn link-btn" href="index.php">Back to portal <span>↗</span></a></div></main><footer class="footer"><span>© 2026 InternHub</span><span>Thank you for applying.</span></footer></body></html>
