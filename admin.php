<?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query(
    "SELECT id, name, usn, department FROM student_profiles ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body><?php
session_start();
require 'db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query(
    "SELECT id, name, usn, department FROM student_profiles ORDER BY id DESC"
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
    <p>Manage registered students</p>

    <table>
        <tr>
            <th>Name</th>
            <th>USN</th>
            <th>Department</th>
        </tr>

        <?php while ($student = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo htmlspecialchars($student['usn']); ?></td>
            <td><?php echo htmlspecialchars($student['department']); ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>

<div class="registration-container">

    <h1>Admin Dashboard</h1>
    <a href="admin_logout.php">Logout</a>
    <p>Manage registered students</p>

    <table>
        <tr>
            <th>Name</th>
            <th>USN</th>
            <th>Department</th>
        </tr>

        <?php while ($student = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($student['name']); ?></td>
            <td><?php echo htmlspecialchars($student['usn']); ?></td>
            <td><?php echo htmlspecialchars($student['department']); ?></td>
        </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>