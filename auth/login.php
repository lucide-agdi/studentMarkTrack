<?php
session_start();
require '../includes/db.php';

if (isset($_POST['login'])) {
    $username = $_POST['uname'];
    $password = $_POST['psw'];
    $stmt = $con->prepare("SELECT user_id FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $username;
            
            header("Location: ../view/dashboard.php");
            exit();
    } else {
       header("Location: ../index.php?error=1");
    }
    $stmt->close();
}
?>