<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>

<h2>Welcome!</h2>
<p>You are logged in.</p>

<a href="logout.php">Logout</a>