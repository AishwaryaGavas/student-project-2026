<?php
session_start();
require 'db.php';

$sql = "SELECT COUNT(*) AS total FROM students";
$result = $conn->query($sql);
$totalStudents = $result->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <h1>🎀 Student Academic Performance System</h1>

    <p class="subtitle">Welcome to the Student Dashboard</p>

    <div class="summary-card">
        <h2>Total Students</h2>
        <h1><?php echo $totalStudents; ?></h1>
    </div>

    <div class="summary-card">

        <h2>Student Marks Card</h2>

        <p>Login with your USN to view your marks.</p>

        <a href="marks_card_login.php" class="add-btn">
            Student Marks Card Login
        </a>

    </div>

    <?php if (isset($_SESSION['admin_id'])): ?>

    <section class="manage-students">

        <h2>Manage Students</h2>

        <p>Delete student records from your website.</p>

        <?php
        $manageResult = $conn->query(
            "SELECT id, name, roll_no FROM students ORDER BY name ASC"
        );

        while ($student = $manageResult->fetch_assoc()):
        ?>

            <div class="manage-student-row">

                <span>
                    <?php echo htmlspecialchars($student['name']); ?>
                    (Roll No: <?php echo htmlspecialchars($student['roll_no']); ?>)
                </span>

                <form action="delete_student.php" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this student?');">

                    <input type="hidden" name="id"
                           value="<?php echo $student['id']; ?>">

                    <button type="submit" class="delete-btn">
                        Delete
                    </button>

                </form>

            </div>

        <?php endwhile; ?>

    </section>

    <?php endif; ?>

</div>

</body>
</html>