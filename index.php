<?php
session_start();
require 'db.php';

$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM student_profiles");
$totalStudents = $totalQuery->fetch_assoc()['total'];

$semester = isset($_GET['semester']) ? (int)$_GET['semester'] : 1;
$term = isset($_GET['term']) ? (int)$_GET['term'] : 1;

if ($semester < 1 || $semester > 8) $semester = 1;
if ($term < 1 || $term > 2) $term = 1;

$students = $conn->query(
    "SELECT id, name, usn FROM student_profiles ORDER BY name ASC"
);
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

    <h2>Student Academic Records</h2>

    <div style="overflow-x:auto;">
        <table>
            <tr>
                <th>USN</th>
                <th>Student Name</th>
                <th>Percentage</th>
                <th>Grade</th>
                <th>Result</th>
                <th>Semester</th>
                <th>Term</th>
                <th>Action</th>
            </tr>

            <?php while ($student = $students->fetch_assoc()): ?>

            <?php
            $stmt = $conn->prepare(
                "SELECT percentage, result
                 FROM semester_marks
                 WHERE student_id = ?
                 AND semester = ?
                 AND term = ?"
            );

            $stmt->bind_param("iii", $student['id'], $semester, $term);
            $stmt->execute();
            $mark = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            $grade = "—";

            if ($mark) {
                $percentage = (float)$mark['percentage'];

                if ($percentage > 90) {
                    $grade = "A+";
                } elseif ($percentage > 80) {
                    $grade = "A";
                } elseif ($percentage > 70) {
                    $grade = "B+";
                } elseif ($percentage > 60) {
                    $grade = "B";
                } elseif ($percentage > 50) {
                    $grade = "C+";
                } elseif ($percentage >= 40) {
                    $grade = "C";
                } else {
                    $grade = "F";
                }
            }
            ?>

            <tr>
                <td><?php echo htmlspecialchars($student['usn']); ?></td>

                <td><?php echo htmlspecialchars($student['name']); ?></td>

                <td>
                    <?php echo $mark ? $mark['percentage'] . '%' : 'Not Available'; ?>
                </td>

                <td><?php echo $grade; ?></td>

                <td>
                    <?php echo $mark ? htmlspecialchars($mark['result']) : '—'; ?>
                </td>

                <td>
                    <form method="GET">
                        <input type="hidden" name="term" value="<?php echo $term; ?>">

                        <select name="semester" onchange="this.form.submit()">
                            <?php for ($i = 1; $i <= 8; $i++): ?>
                                <option value="<?php echo $i; ?>"
                                    <?php if ($semester == $i) echo 'selected'; ?>>
                                    Semester <?php echo $i; ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </form>
                </td>

                <td>
                    <form method="GET">
                        <input type="hidden" name="semester" value="<?php echo $semester; ?>">

                        <select name="term" onchange="this.form.submit()">
                            <option value="1" <?php if ($term == 1) echo 'selected'; ?>>
                                Term 1
                            </option>
                            <option value="2" <?php if ($term == 2) echo 'selected'; ?>>
                                Term 2
                            </option>
                        </select>
                    </form>
                </td>

                <td>
                    <a href="marks_card.php?id=<?php echo $student['id']; ?>&semester=<?php echo $semester; ?>&term=<?php echo $term; ?>"
                       class="add-btn">
                        View Marks Card
                    </a>
                </td>
            </tr>

            <?php endwhile; ?>
        </table>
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
                <input type="hidden" name="id" value="<?php echo $student['id']; ?>">
                <button type="submit" class="delete-btn">Delete</button>
            </form>
        </div>

        <?php endwhile; ?>
    </section>

    <?php endif; ?>

</div>
</body>
</html>