<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = (int)$_POST['student_id'];
    $semester = (int)$_POST['semester'];
    $term = (int)$_POST['term'];

    $s1 = (int)$_POST['subject1'];
    $s2 = (int)$_POST['subject2'];
    $s3 = (int)$_POST['subject3'];
    $s4 = (int)$_POST['subject4'];

    if (
        $student_id <= 0 ||
        $semester < 1 || $semester > 8 ||
        $term < 1 || $term > 2 ||
        min($s1, $s2, $s3, $s4) < 0 ||
        max($s1, $s2, $s3, $s4) > 100
    ) {
        $message = "Please enter valid details and marks.";
    } else {

        $total = $s1 + $s2 + $s3 + $s4;
        $percentage = ($total / 400) * 100;
        $result = min($s1, $s2, $s3, $s4) >= 35 ? "PASS" : "FAIL";

        $stmt = $conn->prepare(
            "INSERT INTO semester_marks
            (student_id, semester, term, subject1, subject2,
             subject3, subject4, total, percentage, result)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            subject1=VALUES(subject1),
            subject2=VALUES(subject2),
            subject3=VALUES(subject3),
            subject4=VALUES(subject4),
            total=VALUES(total),
            percentage=VALUES(percentage),
            result=VALUES(result)"
        );

        $stmt->bind_param(
            "iiiiiiiids",
            $student_id, $semester, $term,
            $s1, $s2, $s3, $s4,
            $total, $percentage, $result
        );

        if ($stmt->execute()) {
            $message = "Marks saved successfully!";
        } else {
            $message = "Unable to save marks.";
        }

        $stmt->close();
    }
}

$students = $conn->query(
    "SELECT id, name, usn FROM student_profiles ORDER BY name"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student Marks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registration-container">

    <h1>Add Student Marks</h1>

    <?php if ($message != ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Select Student</label>
        <select name="student_id" required>
            <option value="">Choose Student</option>
            <?php while ($student = $students->fetch_assoc()): ?>
                <option value="<?= $student['id'] ?>">
                    <?= htmlspecialchars($student['name']) ?> -
                    <?= htmlspecialchars($student['usn']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Select Semester</label>
        <select name="semester" required>
            <option value="">Choose Semester</option>
            <?php for ($i = 1; $i <= 8; $i++): ?>
                <option value="<?= $i ?>">Semester <?= $i ?></option>
            <?php endfor; ?>
        </select>

        <label>Select Term</label>
        <select name="term" required>
            <option value="">Choose Term</option>
            <option value="1">Term 1</option>
            <option value="2">Term 2</option>
        </select>

        <h3>Enter Marks (4 Subjects Only)</h3>

        <input type="number" name="subject1" placeholder="Subject 1" min="0" max="100" required>
        <input type="number" name="subject2" placeholder="Subject 2" min="0" max="100" required>
        <input type="number" name="subject3" placeholder="Subject 3" min="0" max="100" required>
        <input type="number" name="subject4" placeholder="Subject 4" min="0" max="100" required>

        <button type="submit">Save Marks</button>

    </form>

    <br>

    <a href="admin.php">Back to Dashboard</a>

    <br><br>

    <a href="home.php" class="add-btn">Back to Home</a>

</div>

</body>
</html>