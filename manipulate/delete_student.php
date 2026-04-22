<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $student_id = (int)$_GET['id'];
    
    $stmt = $con->prepare("DELETE FROM student WHERE student_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to students directory after deletion
header("Location: ../view/students.php");
exit();
?>
