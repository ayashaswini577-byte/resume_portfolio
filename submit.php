<?php
// submit.php
header('Content-Type: text/html; charset=utf-8');

// Helper to sanitize input
function s($k) {
    return isset($_POST[$k]) ? htmlspecialchars(trim($_POST[$k]), ENT_QUOTES, 'UTF-8') : '';
}

$fullname = s('fullname');
$email    = s('email');
$phone    = s('phone');
$dob      = s('dob');
$gender   = s('gender');
$address  = s('address');
$course   = s('course');
$remark   = s('remark');

// Basic server-side validation
$errors = [];
if ($fullname === '') $errors[] = 'Full name is required.';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
if ($phone === '') $errors[] = 'Phone number is required.';

if (!empty($errors)) {
    // Return an error block (front-end will display)
    echo '<div class="alert error"><strong>Submission error:</strong><ul>';
    foreach ($errors as $err) echo '<li>' . $err . '</li>';
    echo '</ul></div>';
    exit;
}

// Optionally: save to file (CSV) or DB. For demo we'll append to a CSV in a safe location.
// WARNING: In production use DB with prepared statements and secure file permissions.
$csvLine = [
    date('Y-m-d H:i:s'),
    $fullname,
    $email,
    $phone,
    $dob,
    $gender,
    str_replace(["\r","\n"], [' ', ' '], $address),
    $course,
    str_replace(["\r","\n"], [' ', ' '], $remark)
];

$csvFile = __DIR__ . '/submissions.csv';
$fp = @fopen($csvFile, 'a');
if ($fp) {
    fputcsv($fp, $csvLine);
    fclose($fp);
    // You may want to set file permissions in hosting panel so it's not publicly readable.
}

// Respond with formatted HTML to display
?>
<header>
  <h2>Application Submitted</h2>
  <div class="meta">Submission Time: <?php echo date('Y-m-d H:i:s'); ?></div>
</header>

<div class="result-grid">
  <div class="result-row"><strong>Full Name</strong><span><?php echo $fullname; ?></span></div>
  <div class="result-row"><strong>Email</strong><span><?php echo $email; ?></span></div>
  <div class="result-row"><strong>Phone</strong><span><?php echo $phone; ?></span></div>

  <div class="result-row"><strong>Date of Birth</strong><span><?php echo $dob ?: '—'; ?></span></div>
  <div class="result-row"><strong>Gender</strong><span><?php echo $gender ?: '—'; ?></span></div>

  <div class="result-row" style="grid-column:1 / -1"><strong>Address</strong><span><?php echo nl2br($address ?: '—'); ?></span></div>

  <div class="result-row"><strong>Applying For</strong><span><?php echo $course ?: '—'; ?></span></div>
  <div class="result-row"><strong>Remarks</strong><span><?php echo nl2br($remark ?: '—'); ?></span></div>
</div>

<footer style="margin-top:12px;color:#556064;font-size:0.9rem">
  <small>Use the Print button to save this application as PDF or print a hard copy.</small>
</footer>
