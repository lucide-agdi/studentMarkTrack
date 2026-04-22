<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $subject_id = (int)$_GET['id'];
    
    // First safely remove any foreign dependencies if necessary or rely on INNODB CASCADE
    // Delete the course
    $stmt = $con->prepare("DELETE FROM subject WHERE subject_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $subject_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to courses directory after deletion
header("Location: ../view/courses.php");
exit();
?>
