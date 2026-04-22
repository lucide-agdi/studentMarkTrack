<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

require_once '../includes/db.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $grade_id = (int)$_GET['id'];
    
    // Execute parameterized deletion
    $stmt = $con->prepare("DELETE FROM grades WHERE grade_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $grade_id);
        $stmt->execute();
        $stmt->close();
    }
}

// Redirect back to grades directory safely
header("Location: ../view/grades.php");
exit();
?>
