<?php

require 'config.php';
if (isset(($_POST["login_btn"]))) {

    if (empty($_POST['email']) || empty($_POST['password'])) {
        echo '<script>alert("Both fields are required")</script>';
    } 
    else{
            $email = $_POST['email'];
            $password = $_POST['password'];
            $query = "SELECT * FROM admin_login WHERE email = '$email' and password = '$password'";
            $result = mysqli_query($conn, $query);
            
            if (mysqli_num_rows($result) > 0) {
            if ($result) {
                $row = $result->fetch_assoc();
                echo "<script>alert('You have successfully login')</script>";
                require_once '../Web-Project/admin_index.php';
            } 
            else {
                echo "<script>alert('Wrong User number and password')</script>";
                require_once '../Web-Project/admin_login.php';
            }
            }
        }
}