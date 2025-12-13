<?php 
include("initialize.php");

if (isset($_POST['register'])) {

    $firstname        = $_POST['firstname'];
    $lastname         = $_POST['lastname'];
    $username         = $_POST['username'];
    $password         = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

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
    }

    
}
?>