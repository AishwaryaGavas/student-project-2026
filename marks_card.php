<?php
session_start();
require 'db.php';

// Only logged-in students can access this page
if (!isset($_SESSION['student_id'])) {
    header("Location: marks_card_login.php");
    exit;
}

$student_id = $_SESSION['student_id'];
$message = "";
$marks = null;

// Get student information
$student_stmt = $conn->prepare(
    "SELECT name, usn, department, college
     FROM student_profiles
     WHERE id = ?"
);

$student_stmt->bind_param("i", $student_id);
$student_stmt->execute();

$student = $student_stmt->get_result()->fetch_assoc();

$student_stmt->close();

// Get selected semester and term from homepage
$semester = $_SESSION['semester'] ?? 1;
$term = $_SESSION['term'] ?? 1;

// Update selection if student changes it here
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $semester = (int)$_POST['semester'];
    $term = (int)$_POST['term'];

    $_SESSION['semester'] = $semester;
    $_SESSION['term'] = $term;
}

// Validate semester and term
if ($semester < 1 || $semester > 8 || $term < 1 || $term > 2) {

    $message = "Please select a valid semester and term.";

} else {

    // Fetch marks for selected semester and term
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

    if (!$marks) {
        $message = "Marks are not available for this semester and term yet.";
    }

    $stmt->close();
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

    <?php if ($student): ?>

        <p>
            <strong>Name:</strong>
            <?= htmlspecialchars($student['name']) ?>
        </p>

        <p>
            <strong>USN:</strong>
            <?= htmlspecialchars($student['usn']) ?>
        </p>

        <p>
            <strong>Department:</strong>
            <?= htmlspecialchars($student['department']) ?>
        </p>

        <p>
            <strong>College:</strong>
            <?= htmlspecialchars($student['college']) ?>
        </p>

    <?php endif; ?>

    <hr>

    <h3>Select Semester and Term</h3>

    <form method="POST">

        <select name="semester" required>

            <option value="">Choose Semester</option>

            <?php for ($i = 1; $i <= 8; $i++): ?>

                <option value="<?= $i ?>"
                    <?= ($semester == $i) ? 'selected' : '' ?>>

                    Semester <?= $i ?>

                </option>

            <?php endfor; ?>

        </select>

        <select name="term" required>

            <option value="">Choose Term</option>

            <option value="1"
                <?= ($term == 1) ? 'selected' : '' ?>>
                Term 1
            </option>

            <option value="2"
                <?= ($term == 2) ? 'selected' : '' ?>>
                Term 2
            </option>

        </select>

        <button type="submit">View Marks</button>

    </form>

    <?php if ($message != ""): ?>

        <p><?= htmlspecialchars($message) ?></p>

    <?php endif; ?>

    <?php if ($marks): ?>

        <hr>

        <h2>
            Semester <?= $marks['semester'] ?>
            - Term <?= $marks['term'] ?>
        </h2>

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
                <th>Result</th>
                <th><?= htmlspecialchars($marks['result']) ?></th>
            </tr>

        </table>

    <?php endif; ?>

    <br>

    <a href="student_logout.php">Logout</a>

</div>

</body>
</html>