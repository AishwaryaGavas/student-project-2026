<?php
session_start();
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usn = trim($_POST['usn']);
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT id, name, password_hash
         FROM student_profiles
         WHERE usn = ?"
    );

    $stmt->bind_param("s", $usn);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();

    if (
        $student &&
        !empty($student['password_hash']) &&
        password_verify($password, $student['password_hash'])
    ) {
        session_regenerate_id(true);

        $_SESSION['student_id'] = $student['id'];

        header("Location: marks_card.php");
        exit;

    } else {
        $message = "Invalid USN or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Marks Card Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registration-container">

    <h1>Student Marks Card</h1>
    <p>Enter your USN and password</p>

    <?php if ($message != ""): ?>
        <p><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="usn"
               placeholder="Enter USN" required>

        <input type="password" name="password"
               placeholder="Enter Password" required>

        <button type="submit">View Marks Card</button>

    </form>

</div>

</body>
</html>