<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query(
    "SELECT id, name, usn, department
     FROM student_profiles
     ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="registration-container">

    <h1>Admin Dashboard</h1>

    <a href="admin_logout.php">Logout</a>
<br><br>
<a href="add_marks.php">Add / Edit Student Marks</a>
<br><br>
<a href="set_student_password.php">Set Student Password</a>
    <p>Manage registered students</p>

    <table>
        <tr>
            <th>Name</th>
            <th>USN</th>
            <th>Department</th>
        </tr>

        <?php while ($student = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($student['name']) ?></td>
            <td><?= htmlspecialchars($student['usn']) ?></td>
            <td><?= htmlspecialchars($student['department']) ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>