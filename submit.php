<?php
// Receive and validate the form using PHP.
function clean_input(string $key): string {
    return trim((string)($_POST[$key] ?? ""));
}
function safe(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fields = [
    "full_name" => "Full name",
    "dob" => "Date of birth",
    "email" => "Email address",
    "phone" => "Mobile number",
    "gender" => "Gender",
    "nationality" => "Nationality",
    "address" => "Address",
    "qualification" => "Qualification",
    "institution" => "Institution",
    "course" => "Course applying for",
    "admission_year" => "Year of admission"
];

$data = [];
$errors = [];
foreach ($fields as $key => $label) {
    $data[$key] = clean_input($key);
    if (in_array($key, ["full_name", "dob", "email", "phone", "gender", "address", "qualification", "institution", "course", "admission_year"], true) && $data[$key] === "") {
        $errors[] = $label . " is required.";
    }
}

if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if ($data["phone"] !== "" && !preg_match("/^[0-9]{10}$/", $data["phone"])) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if ($errors) {
    http_response_code(400);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Summary</title>
  <link rel="stylesheet" href="style.css">
</head>
<body class="result-body">
  <header class="site-header">
    <div class="brand"><span class="brand-mark">OR</span><span>Online Registration</span></div>
    <span class="header-note">Application summary</span>
  </header>
  <main class="result-wrap">
    <?php if ($errors): ?>
      <section class="result-card error-card">
        <div class="success-icon error-icon">!</div>
        <p class="eyebrow">PLEASE CHECK</p>
        <h1>Application not submitted</h1>
        <p>Some information needs your attention:</p>
        <ul><?php foreach ($errors as $error): ?><li><?= safe($error) ?></li><?php endforeach; ?></ul>
        <a class="submit-btn link-btn" href="index.html">Return to form</a>
      </section>
    <?php else: ?>
      <section class="result-card">
        <div class="success-icon">✓</div>
        <p class="eyebrow">SUBMISSION SUCCESSFUL</p>
        <h1>Application received!</h1>
        <p class="result-subtitle">Thank you, <?= safe($data["full_name"]) ?>. Your submitted information is shown below.</p>
        <div class="application-number">APPLICATION STATUS <strong>Submitted successfully</strong></div>

        <h2 class="details-title">Personal information</h2>
        <div class="details-grid">
          <?php
          $personal = [
            "Full name" => $data["full_name"], "Date of birth" => $data["dob"],
            "Email address" => $data["email"], "Mobile number" => $data["phone"],
            "Gender" => $data["gender"], "Nationality" => $data["nationality"] ?: "Not provided",
            "Address" => $data["address"]
          ];
          foreach ($personal as $label => $value): ?>
            <div class="detail"><span><?= safe($label) ?></span><strong><?= nl2br(safe($value)) ?></strong></div>
          <?php endforeach; ?>
        </div>

        <h2 class="details-title">Academic information</h2>
        <div class="details-grid">
          <?php
          $academic = [
            "Qualification" => $data["qualification"], "Institution" => $data["institution"],
            "Course" => $data["course"], "Admission year" => $data["admission_year"]
          ];
          foreach ($academic as $label => $value): ?>
            <div class="detail"><span><?= safe($label) ?></span><strong><?= safe($value) ?></strong></div>
          <?php endforeach; ?>
        </div>
        <div class="result-actions">
          <button class="submit-btn" onclick="window.print()">Print application <span>↗</span></button>
          <a class="secondary-btn" href="index.html">Submit another response</a>
        </div>
        <p class="small-note">This is a demonstration application. The information is displayed for this submission and is not stored in a database.</p>
      </section>
    <?php endif; ?>
    <footer>© 2026 Online Registration Portal · Academic project</footer>
  </main>
</body>
</html>
