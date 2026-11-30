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
     ORDER BY id ASC"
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

    <p>Manage registered students</p>

    <div style="overflow-x:auto;">
        <table>
            <tr>
                <th>Name</th>
                <th>USN</th>
                <th>Department</th>
                <th>Action</th>
            </tr>

            <?php while ($student = $result->fetch_assoc()): ?>

            <tr>
                <td><?= htmlspecialchars($student['name']) ?></td>

                <td><?= htmlspecialchars($student['usn']) ?></td>

                <td><?= htmlspecialchars($student['department']) ?></td>

                <td>
                    <form action="delete_student.php" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this student?');">

                        <input type="hidden" name="id"
                               value="<?= $student['id'] ?>">

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>

                    </form>
                </td>
            </tr>

            <?php endwhile; ?>

        </table>
    </div>

    <br><br>

    <a href="home.php" class="add-btn">Back to Home</a>

</div>

</body>
</html>
