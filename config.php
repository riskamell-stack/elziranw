<?php
$conn = mysqli_connect("localhost:3306", "root", "root", "elzira_beauty");
session_start();

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}
?>
