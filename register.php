<?php
require 'db.php';

$message = "";
$generatedUSN = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $department = trim($_POST['department']);
    $college = trim($_POST['college']);
    $mobile = trim($_POST['mobile']);

    // Find the highest existing numeric USN
    $result = $conn->query(
        "SELECT MAX(CAST(usn AS UNSIGNED)) AS last_usn
         FROM student_profiles
         WHERE usn REGEXP '^[0-9]+$'"
    );

    $row = $result->fetch_assoc();

    // Generate the next USN
    $nextUSN = ((int)$row['last_usn']) + 1;
    $generatedUSN = str_pad($nextUSN, 3, "0", STR_PAD_LEFT);

    $stmt = $conn->prepare(
        "INSERT INTO student_profiles
        (name, usn, department, college, mobile)
        VALUES (?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssss",
        $name,
        $generatedUSN,
        $department,
        $college,
        $mobile
    );

    if ($stmt->execute()) {
        $message = "Registration successful!";
    } else {
        $message = "Registration failed. Please try again.";
        $generatedUSN = "";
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

        <?php if ($generatedUSN != ""): ?>
            <h2>Your USN: <?php echo htmlspecialchars($generatedUSN); ?></h2>
        <?php endif; ?>

    <?php endif; ?>

    <form method="POST">

        <input type="text" name="name"
               placeholder="Student Name" required>

        <input type="text" name="department"
               placeholder="Department" required>

        <input type="text" name="college"
               placeholder="College Name" required>

        <input type="tel" name="mobile"
               placeholder="Mobile Number" required>

        <button type="submit">Register</button>

    </form>

    <br>

    <a href="home.php" class="add-btn">Back to Home</a>

</div>

</body>
</html>
