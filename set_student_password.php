<?php
session_start();
require 'db.php';

// Only admin can access this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = (int)$_POST['student_id'];
    $password = $_POST['password'];

    if ($student_id <= 0 || strlen($password) < 8) {

        $message = "Select a student and enter a password of at least 8 characters.";

    } else {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "UPDATE student_profiles
             SET password_hash = ?
             WHERE id = ?"
        );

        $stmt->bind_param("si", $password_hash, $student_id);

        if ($stmt->execute() && $stmt->affected_rows >= 0) {
            $message = "Student password saved successfully!";
        } else {
            $message = "Unable to save password.";
        }

        $stmt->close();
    }
}

// Get registered students
$students = $conn->query(
    "SELECT id, name, usn
     FROM student_profiles
     ORDER BY name"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Set Student Password</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registration-container">

    <h1>Set Student Password</h1>

    <?php if ($message != ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Select Student</label>

        <select name="student_id" required>
            <option value="">Choose Student</option>

            <?php while ($student = $students->fetch_assoc()): ?>
                <option value="<?= $student['id'] ?>">
                    <?= htmlspecialchars($student['name']) ?>
                    - <?= htmlspecialchars($student['usn']) ?>
                </option>
            <?php endwhile; ?>

        </select>

        <label>Set Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter a private password"
            minlength="8"
            required
        >

        <button type="submit">Save Password</button>

    </form>

    <br>
    <a href="admin.php">Back to Dashboard</a>

</div>

</body>
</html>