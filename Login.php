<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h2>Welcome!</h2>
<p>You are logged in.</p>

<a href="logout.php">Logout</a>

</body>
</html>