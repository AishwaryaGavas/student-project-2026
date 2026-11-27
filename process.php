<?php

require 'db.php';

$name = trim($_POST['name'] ?? '');
$rollNo = $_POST['rollNo'] ?? '';
$marks = $_POST['marks'] ?? [];

if (
    $name === '' ||
    !ctype_digit((string)$rollNo) ||
    (int)$rollNo <= 0 ||
    !is_array($marks) ||
    count($marks) !== 5
) {
    exit("Please enter valid student details.");
}

foreach ($marks as $mark) {
    if (
        !is_scalar($mark) ||
        !ctype_digit((string)$mark) ||
        (int)$mark < 0 ||
        (int)$mark > 100
    ) {
        exit("Enter valid marks between 0 and 100.");
    }
}

$rollNo = (int)$rollNo;
$marks = array_map('intval', $marks);

$input = $name . "\n" . $rollNo . "\n";

foreach ($marks as $mark) {
    $input .= $mark . "\n";
}

$process = proc_open(
    ['./student'],
    [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w']
    ],
    $pipes,
    __DIR__
);

if (!is_resource($process)) {
    exit("Unable to start C program.");
}

fwrite($pipes[0], $input);
fclose($pipes[0]);

$output = stream_get_contents($pipes[1]);
fclose($pipes[1]);

$error = stream_get_contents($pipes[2]);
fclose($pipes[2]);

$status = proc_close($process);

if ($status !== 0) {
    exit("C program error: " . htmlspecialchars($error));
}

preg_match('/Total Marks: (\d+)\/500/', $output, $totalMatch);
preg_match('/Percentage: ([\d.]+)%/', $output, $percentageMatch);
preg_match('/Result: (PASS|FAIL)/', $output, $resultMatch);
preg_match('/Eligibility: (ELIGIBLE|NOT ELIGIBLE)/', $output, $eligibilityMatch);

if (
    !isset($totalMatch[1], $percentageMatch[1],
           $resultMatch[1], $eligibilityMatch[1])
) {
    exit("Unable to read the C program result. Please check its output.");
}

$total = (int)$totalMatch[1];
$percentage = (float)$percentageMatch[1];
$result = $resultMatch[1];
$eligibility = $eligibilityMatch[1];

$m1 = $marks[0];
$m2 = $marks[1];
$m3 = $marks[2];
$m4 = $marks[3];
$m5 = $marks[4];

$stmt = $conn->prepare(
    "INSERT INTO students
    (name, roll_no, subject1, subject2, subject3, subject4,
     subject5, total, percentage, result, eligibility)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "siiiiiiidss",
    $name, $rollNo, $m1, $m2, $m3, $m4, $m5,
    $total, $percentage, $result, $eligibility
);

$saved = $stmt->execute();

if (!$saved) {
    if ($stmt->errno === 1062) {
        exit("This roll number already exists. Please use a different roll number.");
    }

    exit("Unable to save student result: " . htmlspecialchars($stmt->error));
}

$stmt->close();
$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Result</title>

<link rel="stylesheet" href="style.css">

<style>
body {
    background: linear-gradient(135deg, #ffe4ec, #fff0f5);
}

.result-card {
    max-width: 600px;
    background: white;
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 10px 30px rgba(219,112,147,0.2);
    text-align: center;
}

.result-box {
    background: #fff0f5;
    padding: 25px;
    border-radius: 18px;
    margin-top: 20px;
    text-align: left;
}

.result-box p {
    font-size: 17px;
    color: #a34f73;
    padding: 8px;
    border-bottom: 1px solid #f7c5d7;
}

.result-box strong {
    color: #d94f83;
}

.status {
    color: #d94f83;
    font-weight: bold;
}

button {
    background: #e879a3;
    color: white;
    padding: 14px 25px;
    border: none;
    border-radius: 12px;
    margin-top: 25px;
    cursor: pointer;
    font-size: 16px;
}
</style>
</head>

<body>

<div class="container result-card">

    <h1>♡ Student Result ♡</h1>

    <p>Academic Performance Report</p>

    <div class="result-box">

        <p><strong>Student Name:</strong> <?= htmlspecialchars($name) ?></p>

        <p><strong>Roll Number:</strong> <?= htmlspecialchars((string)$rollNo) ?></p>

        <p><strong>Total Marks:</strong> <?= $total ?>/500</p>

        <p><strong>Percentage:</strong> <?= number_format($percentage, 2) ?>%</p>

        <p><strong>Result:</strong> <span class="status"><?= htmlspecialchars($result) ?></span></p>

        <p><strong>Eligibility:</strong> <span class="status"><?= htmlspecialchars($eligibility) ?></span></p>

        <p><strong>Database:</strong> Result saved successfully ♡</p>

    </div>

    <button onclick="window.location.href='index.html'">
        Back to Home ♡
    </button>

</div>

</body>
</html>