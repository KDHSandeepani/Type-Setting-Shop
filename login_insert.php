<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'config.php';
if (isset(($_POST["login_btn"]))) {

    if (empty($_POST['email']) || empty($_POST['password'])) {
        echo '<script>alert("Both fields are required")</script>';
    } else {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $encpass = md5($password);
        $query = "SELECT * FROM register WHERE email = '$email' and password = '$encpass'";
        $result = $conn->query($query);

        if ($result->num_rows == 0) {


            echo "<script>alert('You have un-successfully login')</script>";
            require_once '../Web-Project/login.php';
        } else {
            $row = $result->fetch_assoc();
            $_SESSION ['email']=$row['email'];
            echo "<script>alert('You have successfully login')</script>";
            require_once '../Web-Project/c_index.php';
        }
    }
}
