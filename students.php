<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'db.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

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
        $message = "Please enter valid student details.";
    } else {

        $marks = array_values($marks);
        $valid = true;

        foreach ($marks as $mark) {
            if (
                $mark === '' ||
                !ctype_digit((string)$mark) ||
                (int)$mark < 0 ||
                (int)$mark > 100
            ) {
                $valid = false;
                break;
            }
        }

        if (!$valid) {
            $message = "Marks must be between 0 and 100.";
        } else {

            $marks = array_map('intval', $marks);

            $total = array_sum($marks);
            $percentage = $total / 5;

            $pass = true;

            foreach ($marks as $mark) {
                if ($mark < 35) {
                    $pass = false;
                    break;
                }
            }

            $result = $pass ? "PASS" : "FAIL";

            $eligibility = ($pass && $percentage >= 60)
                ? "ELIGIBLE"
                : "NOT ELIGIBLE";

            $stmt = $conn->prepare(
                "INSERT INTO students
                (name, roll_no, subject1, subject2, subject3,
                 subject4, subject5, total, percentage, result, eligibility)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "siiiiiiidss",
                $name,
                $rollNo,
                $marks[0],
                $marks[1],
                $marks[2],
                $marks[3],
                $marks[4],
                $total,
                $percentage,
                $result,
                $eligibility
            );

            if ($stmt->execute()) {
                header("Location: index.php");
                exit;
            } else {
                $message = "Unable to save student. Roll number may already exist.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add New Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="markcard">

    <h1>🎀 Add New Student</h1>

    <?php if ($message !== '') { ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <label>Student Name</label>
        <input type="text" name="name" required>

        <label>Roll Number</label>
        <input type="number" name="rollNo" min="1" required>

        <?php for ($i = 1; $i <= 5; $i++) { ?>
            <label>Subject <?php echo $i; ?> Marks</label>
            <input type="number" name="marks[]" min="0" max="100" required>
        <?php } ?>

        <button type="submit" class="add-btn">
            Save Student
        </button>
<button type="submit" class="add-btn">Add Student</button>
    </form>

    <a href="index.php" class="back-btn">
        ← Back to Student List
    </a>

</div>

</body>
</html>

