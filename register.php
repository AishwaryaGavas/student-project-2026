<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $usn = trim($_POST['usn']);
    $department = trim($_POST['department']);
    $college = trim($_POST['college']);
    $mobile = trim($_POST['mobile']);

    $stmt = $conn->prepare(
        "INSERT INTO student_profiles
        (name, usn, department, college, mobile)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $name,
        $usn,
        $department,
        $college,
        $mobile
    );

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed. USN may already exist.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registration-container">

    <h1>Student Registration</h1>
    <p>Enter your details</p>

    <?php if ($message != ""): ?>
        <p><?php echo htmlspecialchars($message); ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="name"
               placeholder="Student Name" required>

        <input type="text" name="usn"
               placeholder="University Seat Number (USN)" required>

        <input type="text" name="department"
               placeholder="Department" required>

        <input type="text" name="college"
               placeholder="College Name" required>

        <input type="tel" name="mobile"
               placeholder="Mobile Number" required>

        <button type="submit">Register</button>

    </form>

</div>

</body>
</html>