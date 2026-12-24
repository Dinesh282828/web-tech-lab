<?php
// process.php - server-side processing for the Online Registration Form
// Receives POST data, validates it, and displays a formatted success page.
function clean($v){ return htmlspecialchars(trim($v ?? ''), ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html'); exit;
}
$name = clean($_POST['name'] ?? '');
$usn = strtoupper(clean($_POST['usn'] ?? ''));
$email = clean($_POST['email'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$branch = clean($_POST['branch'] ?? '');
$semester = clean($_POST['semester'] ?? '');
$gender = clean($_POST['gender'] ?? '');
$dob = clean($_POST['dob'] ?? '');
$address = clean($_POST['address'] ?? '');
$course = clean($_POST['course'] ?? '');

$errors = [];
if ($name === '') $errors[] = 'Full name is required.';
if (!preg_match('/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/', $usn)) $errors[] = 'Invalid USN format.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email address.';
if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) $errors[] = 'Invalid 10-digit phone number.';
if ($branch === '' || $semester === '' || $gender === '' || $dob === '' || $course === '')
    $errors[] = 'All required fields must be filled.';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">
<title>Registration Result</title><link rel="stylesheet" href="style.css"></head><body>
<header class="site"><h1>Online Application / Registration Form</h1>
<p>Processed by PHP (process.php)</p></header>
<main><section class="card">
<?php if ($errors): ?>
  <h2>Submission Failed</h2>
  <ul><?php foreach ($errors as $e) echo '<li>' . $e . '</li>'; ?></ul>
  <p><a href="index.html">Go back to the form</a></p>
<?php else: ?>
  <div class="success"><strong>Registration Successful!</strong>
  Your application has been received and processed by PHP on the server.</div>
  <h2>Submitted Details</h2>
  <table>
    <tr><th>Full Name</th><td><?= $name ?></td></tr>
    <tr><th>USN</th><td><?= $usn ?></td></tr>
    <tr><th>Email</th><td><?= $email ?></td></tr>
    <tr><th>Phone</th><td><?= $phone ?></td></tr>
    <tr><th>Branch</th><td><?= $branch ?></td></tr>
    <tr><th>Semester</th><td><?= $semester ?></td></tr>
    <tr><th>Gender</th><td><?= $gender ?></td></tr>
    <tr><th>Date of Birth</th><td><?= $dob ?></td></tr>
    <tr><th>Address</th><td><?= $address !== '' ? $address : '-' ?></td></tr>
    <tr><th>Course / Event</th><td><?= $course ?></td></tr>
  </table>
  <button class="btn" onclick="window.print()">Print Details</button>
  <p><a href="index.html">Submit another application</a></p>
<?php endif; ?>
</section></main>
<footer class="site">Harsh Tewari &middot; 1BI24CS068 &middot; Web Lab Programming Assignment 2</footer>
</body></html>
