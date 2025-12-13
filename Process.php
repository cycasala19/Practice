<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];

// hardcoded account (for activity only)
if ($username == "admin" && $password == "1234") {
    $_SESSION['user'] = $username;
    header("Location: home.php");
} else {
    echo "Invalid username or password";
}
?>