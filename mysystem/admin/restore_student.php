<?php
require_once "auth.php";
require_once "../classes/student.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: recycle_bin.php?error=Invalid ID.");
    exit;
}

$student_id = $_GET['id'];
$studentObj = new Student();

if ($studentObj->restoreStudent($student_id)) {
    header("Location: recycle_bin.php?message=Student record restored successfully.");
} else {
    header("Location: recycle_bin.php?error=Failed to restore student record.");
}
exit;
?>