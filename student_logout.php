<?php
session_start();

unset($_SESSION['student_id']);

session_destroy();

header("Location: marks_card_login.php");
exit;
?>