<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? '';

    if (ctype_digit((string)$id) && (int)$id > 0) {

        $id = (int)$id;

        $conn->begin_transaction();

        try {

            // Delete the student's semester marks first
            $stmt = $conn->prepare(
                "DELETE FROM semester_marks WHERE student_id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            // Delete the student profile
            $stmt = $conn->prepare(
                "DELETE FROM student_profiles WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            $deleted = $stmt->affected_rows;
            $stmt->close();

            $conn->commit();

            header("Location: admin.php?deleted=" . $deleted);
            exit;

        } catch (Exception $e) {

            $conn->rollback();

            error_log($e->getMessage());

            header("Location: admin.php?error=delete");
            exit;
        }
    }
}

header("Location: admin.php");
exit;
?>