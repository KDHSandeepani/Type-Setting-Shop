<?php
require_once './config.php';
if(isset($_POST['register_btn'])){

    $full_name = $_POST['full_name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $mobile_no= $_POST['mobile_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    $password = $_POST['password'];
    $confirm_password = $_POST['Confirm_Passsword'];

if($password == $confirm_password){
    $pass = md5($password);
    $sql = "INSERT INTO register (full_name,address,email,mobile_no,whatsapp_no,password) "
            . "VALUES ('$full_name','$address','$email','$mobile_no','$whatsapp_no','$pass')";
    $result = mysqli_query($conn,$sql);       
        if($result){
                echo "<script>alert('You have successfully register')</script>";
                require_once '../Web-Project/login.php';
            }
        else{
                echo "<script>alert('You have un-successfully register')</script>";
                require_once '../Web-Project/register.php';
            }
}
}





