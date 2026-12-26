<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

function clean(string $v): string {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

date_default_timezone_set('Asia/Kolkata');

$name     = clean($_POST["name"] ?? "");
$usn      = strtoupper(clean($_POST["usn"] ?? ""));
$dob      = clean($_POST["dob"] ?? "");
$gender   = clean($_POST["gender"] ?? "");
$email    = clean($_POST["email"] ?? "");
$mobile   = clean($_POST["mobile"] ?? "");
$address  = clean($_POST["address"] ?? "");
$course   = clean($_POST["course"] ?? "");
$semester = clean($_POST["semester"] ?? "");
$quota    = clean($_POST["quota"] ?? "");

$ageText = "—";
if ($dob) {
    $birth = new DateTime($dob);
    $today = new DateTime();
    if ($birth <= $today) {
        $ageText = $birth->diff($today)->y . " years";
    }
}
$submittedAt = date('d M Y, h:i A');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Summary — CampusConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrapper">
        <div class="summary-card">
            <div class="summary-banner">
                <div class="check-circle">&#10003;</div>
                <div>
                    <h1>Registration Successful</h1>
                    <p>Submitted on <?= $submittedAt ?> &bull; CampusConnect Portal</p>
                </div>
            </div>

            <table class="summary-table">
                <tbody>
                    <tr><th>Student Name</th><td><?= $name ?></td></tr>
                    <tr><th>USN</th><td class="mono"><?= $usn ?></td></tr>
                    <tr><th>Date of Birth</th><td><?= $dob ?> (<?= $ageText ?>)</td></tr>
                    <tr><th>Gender</th><td><?= $gender ?></td></tr>
                    <tr><th>Email Address</th><td><?= $email ?></td></tr>
                    <tr><th>Mobile Number</th><td><?= $mobile ?></td></tr>
                    <tr><th>Address</th><td><?= $address ?></td></tr>
                    <tr><th>Course / Branch</th><td><?= $course ?></td></tr>
                    <tr><th>Semester</th><td><?= $semester ?></td></tr>
                    <tr><th>Admission Quota</th><td><?= $quota ?></td></tr>
                </tbody>
            </table>

            <div class="wizard-actions no-print">
                <a href="index.php" class="btn-outline link">&larr; Register Another</a>
                <button onclick="window.print()" class="btn-teal">Print Summary</button>
            </div>
        </div>
    </div>
</body>
</html>
