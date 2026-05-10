<?php
$conn = new mysqli("localhost", "root", "", "socialnet");
session_start();
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: /socialnet/signin.php");
        exit();
    }
}
?>
