<?php
session_start();
require 'db.php';

$message = "";

// Get semester and term selected on homepage
$semester = isset($_GET['semester']) ? (int)$_GET['semester'] : 1;
$term = isset($_GET['term']) ? (int)$_GET['term'] : 1;

// Validate selections
if ($semester < 1 || $semester > 8) {
    $semester = 1;
}

if ($term < 1 || $term > 2) {
    $term = 1;
}

// Process student login
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usn = trim($_POST['usn']);

    $semester = (int)$_POST['semester'];
    $term = (int)$_POST['term'];

    if ($semester < 1 || $semester > 8 || $term < 1 || $term > 2) {

        $message = "Invalid semester or term.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id FROM student_profiles WHERE usn = ?"
        );

        $stmt->bind_param("s", $usn);
        $stmt->execute();

        $student = $stmt->get_result()->fetch_assoc();

        if ($student) {

            session_regenerate_id(true);

            $_SESSION['student_id'] = $student['id'];
            $_SESSION['semester'] = $semester;
            $_SESSION['term'] = $term;

            header("Location: marks_card.php");
            exit;

        } else {

            $message = "USN not found. Please check your USN.";

        }

        $stmt->close();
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

    <p>Enter your USN to view your marks.</p>

    <?php if ($message != ""): ?>

        <p><?= htmlspecialchars($message) ?></p>

    <?php endif; ?>

    <form method="POST">

        <input
            type="text"
            name="usn"
            placeholder="Enter your USN"
            required
        >

        <input type="hidden" name="semester"
               value="<?= $semester ?>">

        <input type="hidden" name="term"
               value="<?= $term ?>">

        <button type="submit">View Marks Card</button>

    </form>

</div>

</body>
</html>