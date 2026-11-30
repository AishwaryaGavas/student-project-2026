<?php
require 'db.php';

$student_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$semester = isset($_GET['semester']) ? (int)$_GET['semester'] : 1;
$term = isset($_GET['term']) ? (int)$_GET['term'] : 1;

if ($student_id <= 0 || $semester < 1 || $semester > 8 || $term < 1 || $term > 2) {
    die("Invalid marks card selection.");
}

$student_stmt = $conn->prepare(
    "SELECT name, usn, department, college
     FROM student_profiles
     WHERE id = ?"
);

$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();
$student = $student_stmt->get_result()->fetch_assoc();
$student_stmt->close();

if (!$student) {
    die("Student not found.");
}

$stmt = $conn->prepare(
    "SELECT *
     FROM semester_marks
     WHERE student_id = ?
     AND semester = ?
     AND term = ?"
);

$stmt->bind_param("iii", $student_id, $semester, $term);
$stmt->execute();
$marks = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$marks) {
    $message = "Marks are not available for this semester and term yet.";
} else {
    $percentage = (float)$marks['percentage'];

    if ($percentage > 90) {
        $grade = "A+";
    } elseif ($percentage > 80) {
        $grade = "A";
    } elseif ($percentage > 70) {
        $grade = "B+";
    } elseif ($percentage > 60) {
        $grade = "B";
    } elseif ($percentage > 50) {
        $grade = "C+";
    } elseif ($percentage >= 40) {
        $grade = "C";
    } else {
        $grade = "F";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Student Marks Card</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="registration-container">

    <h1>Student Marks Card</h1>

    <p><strong>Name:</strong> <?= htmlspecialchars($student['name']) ?></p>

    <p><strong>USN:</strong> <?= htmlspecialchars($student['usn']) ?></p>

    <p><strong>Department:</strong> <?= htmlspecialchars($student['department']) ?></p>

    <p><strong>College:</strong> <?= htmlspecialchars($student['college']) ?></p>

    <hr>

    <h2>Semester <?= $semester ?> - Term <?= $term ?></h2>

    <?php if (!$marks): ?>

        <p><?= htmlspecialchars($message) ?></p>

    <?php else: ?>

        <table>
            <tr>
                <th>Subject</th>
                <th>Marks</th>
            </tr>

            <tr>
                <td>Subject 1</td>
                <td><?= $marks['subject1'] ?></td>
            </tr>

            <tr>
                <td>Subject 2</td>
                <td><?= $marks['subject2'] ?></td>
            </tr>

            <tr>
                <td>Subject 3</td>
                <td><?= $marks['subject3'] ?></td>
            </tr>

            <tr>
                <td>Subject 4</td>
                <td><?= $marks['subject4'] ?></td>
            </tr>

            <tr>
                <th>Total</th>
                <th><?= $marks['total'] ?> / 400</th>
            </tr>

            <tr>
                <th>Percentage</th>
                <th><?= $marks['percentage'] ?>%</th>
            </tr>

            <tr>
                <th>Grade</th>
                <th><?= $grade ?></th>
            </tr>

            <tr>
                <th>Result</th>
                <th><?= htmlspecialchars($marks['result']) ?></th>
            </tr>
        </table>

    <?php endif; ?>

    <br><br>

    <a href="home.php" class="add-btn">Back to Home</a>

</div>

</body>
</html>