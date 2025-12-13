<?php 
include("initialize.php");

if (isset($_POST['register'])) {

    $firstname        = trim($_POST['firstname']);
    $lastname         = trim($_POST['lastname']);
    $username         = trim($_POST['username']);
    $password         = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // VALIDATION
    if (empty($firstname)) {
        $error_message = "Firstname is required.";
    } elseif (empty($lastname)) {
        $error_message = "Lastname is required.";
    } elseif (empty($username)) {
        $error_message = "Username is required.";
    } elseif (empty($password)) {
        $error_message = "Password is required.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match.";
    } else {
        // CHECK IF USERNAME EXISTS
        $check = $connection->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error_message = "Username already taken.";
        } else {
            // INSERT NEW USER
            $stmt = $connection->prepare(
                "INSERT INTO users (firstname, lastname, username, password) VALUES (?, ?, ?, ?)"
            );
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt->bind_param("ssss", $firstname, $lastname, $username, $hashed_password);

            if ($stmt->execute()) {
                $_SESSION['alert_message'] = "Registration successful! You may now login.";
                header("Location: index.php");
                exit;
            } else {
                $error_message = "Error while registering user.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2 align="center">Register</h2>

<div align="center">
    <?php 
    if (!empty($error_message)) {
        echo "<b style='color:red;'>$error_message</b><br><br>";
    }
    ?>
</div>

<form action="" method="POST">
<center>
<table border="1" width="30%">
    <tr>
        <td>Firstname</td>
        <td><input type="text" name="firstname"></td>
    </tr>
    <tr>
        <td>Lastname</td>
        <td><input type="text" name="lastname"></td>
    </tr>
    <tr>
        <td>Username</td>
        <td><input type="text" name="username"></td>
    </tr>
    <tr>
        <td>Password</td>
        <td><input type="password" name="password"></td>
    </tr>
    <tr>
        <td>Confirm Password</td>
        <td><input type="password" name="confirm_password"></td>
    </tr>
    <tr>
        <td colspan="2" align="center">
            <button type="submit" name="register">Register</button>
        </td>
    </tr>
</table>
<br>
<a href="index.php">Back</a>
</center>
</form>

</body>
</html>