<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'db.php';

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Invalid student selection.");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Mark Card</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="markcard">

    <h1>🎀 STUDENT MARK CARD</h1>
    <p>Academic Performance Report</p>

    <div class="student-info">
        <p><strong>Student Name:</strong>
            <?php echo htmlspecialchars($student['name']); ?></p>

        <p><strong>Roll Number:</strong>
            <?php echo htmlspecialchars($student['roll_no']); ?></p>
    </div>

    <h2>Subject-wise Marks</h2>

    <table>
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>

        <?php for ($i = 1; $i <= 5; $i++) { ?>
        <tr>
            <td>Subject <?php echo $i; ?></td>
            <td><?php echo htmlspecialchars($student['subject' . $i]); ?>/100</td>
        </tr>
        <?php } ?>
    </table>

    <div class="result-details">
        <h3>Total Marks: <?php echo $student['total']; ?>/500</h3>
        <h3>Percentage: <?php echo $student['percentage']; ?>%</h3>
        <h3>Result: <?php echo htmlspecialchars($student['result']); ?></h3>
        <h3>Eligibility: <?php echo htmlspecialchars($student['eligibility']); ?></h3>
    </div>

    <br>

    <a href="index.php" class="back-btn">← Back to Student List</a>

    <br><br>

    <a href="home.php" class="add-btn">Back to Home</a>

</div>

</body>
</html>