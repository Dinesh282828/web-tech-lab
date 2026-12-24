<?php
// Receives the registration form, checks every field again on the server,
// and shows either a registration slip or a list of problems.

// If someone opens this page directly, send them to the form
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: /");
    exit;
}

$allowedGenders = ["Male", "Female", "Other"];
$allowedBranches = [
    "Computer Science",
    "Information Science",
    "Electronics and Communication",
    "Mechanical",
    "Civil",
    "Other",
];
$allowedSkills = ["Frontend", "Backend", "Design", "Machine learning", "Hardware"];

// Read one text field safely. Returns "" if it is missing or is not text.
function readField($key)
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
        return "";
    }
    return trim($_POST[$key]);
}

// Make text safe to print inside HTML, so typed-in tags are shown and not run (XSS)
function safe($text)
{
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// ---------- 1. Read the form ----------
$fullName = readField("fullName");
$email = readField("email");
$phone = readField("phone");
$dob = readField("dob");
$gender = readField("gender");
$college = readField("college");
$branch = readField("branch");
$semester = readField("semester");
$idea = readField("idea");

$skills = [];
if (isset($_POST["skills"]) && is_array($_POST["skills"])) {
    // Keep only the skills that are really on our list
    $skills = array_intersect($allowedSkills, $_POST["skills"]);
}

// ---------- 2. Check it ----------
// The jQuery checks can be skipped by anyone, so the server cannot trust them
$errors = [];

if (strlen($fullName) < 2 || strlen($fullName) > 200) {
    $errors[] = "Enter your full name.";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Enter a valid email address.";
}
if (!preg_match('/^[6-9][0-9]{9}$/D', $phone)) {
    $errors[] = "Enter a valid 10-digit mobile number.";
}

// The second check rejects dates that do not exist, like 2005-02-31
$birthDate = DateTime::createFromFormat("!Y-m-d", $dob);
if (!$birthDate || $birthDate->format("Y-m-d") !== $dob || $birthDate > new DateTime()) {
    $errors[] = "Choose a valid date of birth.";
}
if (!in_array($gender, $allowedGenders, true)) {
    $errors[] = "Choose your gender.";
}
if ($college === "" || strlen($college) > 300) {
    $errors[] = "Enter your college name.";
}
if (!in_array($branch, $allowedBranches, true)) {
    $errors[] = "Choose your branch.";
}
if (!preg_match('/^[1-8]$/D', $semester)) {
    $errors[] = "Choose your semester.";
}
if (count($skills) === 0) {
    $errors[] = "Pick at least one skill.";
}
if (strlen($idea) > 1200) {
    $errors[] = "Keep your idea under 300 characters.";
}

$isValid = count($errors) === 0;

if ($isValid) {
    $registrationId = "NB27-" . strtoupper(bin2hex(random_bytes(3)));

    date_default_timezone_set("Asia/Kolkata");
    $registeredOn = date("j F Y, g:i A");
} else {
    http_response_code(422);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $isValid ? "Registered" : "Check your details" ?> | Night Build 2027</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Sofia+Sans+Extra+Condensed:wght@800&family=Sofia+Sans:wght@400..700&display=swap">
  <link rel="stylesheet" href="/style.css">
</head>
<body>

<?php if ($isValid): ?>

  <header class="result">
    <h1>You're registered</h1>
    <p>Print this slip or save it as a PDF.</p>
  </header>

  <main>
    <section class="pass slip">
      <div class="slip-main">
        <p class="slip-name"><?= safe($fullName) ?></p>
        <table>
          <tr><th scope="row">Email</th><td><?= safe($email) ?></td></tr>
          <tr><th scope="row">Mobile</th><td><?= safe($phone) ?></td></tr>
          <tr><th scope="row">Date of birth</th><td><?= $birthDate->format("j F Y") ?></td></tr>
          <tr><th scope="row">Gender</th><td><?= safe($gender) ?></td></tr>
          <tr><th scope="row">College</th><td><?= safe($college) ?></td></tr>
          <tr><th scope="row">Branch</th><td><?= safe($branch) ?></td></tr>
          <tr><th scope="row">Semester</th><td><?= safe($semester) ?></td></tr>
          <tr><th scope="row">Skills</th><td><?= safe(implode(", ", $skills)) ?></td></tr>
<?php if ($idea !== ""): ?>
          <tr><th scope="row">Idea</th><td><?= nl2br(safe($idea)) ?></td></tr>
<?php endif; ?>
          <tr><th scope="row">Registered on</th><td><?= $registeredOn ?></td></tr>
        </table>
      </div>

      <!-- The tear-off part of the pass, with every window lit -->
      <div class="stub">
        <p class="slip-event">Night Build 2027</p>
        <div class="windows" aria-hidden="true">
<?php for ($i = 1; $i <= 9; $i++): ?>
          <span class="window lit"></span>
<?php endfor; ?>
        </div>
        <p class="slip-id"><?= $registrationId ?></p>
      </div>
    </section>

    <div class="actions">
      <button type="button" onclick="window.print()">Print slip</button>
      <a href="/">Register someone else</a>
    </div>
  </main>

<?php else: ?>

  <header class="result">
    <h1>Check your details</h1>
    <p>The form was not submitted because of these problems:</p>
  </header>

  <main>
    <ul class="problems">
<?php foreach ($errors as $error): ?>
      <li><?= safe($error) ?></li>
<?php endforeach; ?>
    </ul>
    <div class="actions">
      <button type="button" onclick="history.back()">Go back and fix</button>
    </div>
  </main>

<?php endif; ?>

  <footer>
    <p>This is a sample event, and nothing you enter is stored.</p>
  </footer>

</body>
</html>
