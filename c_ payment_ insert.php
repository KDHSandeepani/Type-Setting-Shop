<?php
require './config.php';

if (isset($_POST['save_image'])) {
     $full_name = $_POST['full_name'];
    $bank = $_POST['bank_name'];
    $image = $_FILES['payment_image']['name'];

    $allowed_exttension = array('gif', 'png', 'jpg', 'jpeg');
    $filename = $_FILES['payment_image']['name'];
    $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
    
if (!in_array($file_extension, $allowed_exttension)) {
        $_SESSION['status'] = "You have allowed with only jpg.png.jpeg.gif";
        header('Location:c_ payment.php');} 
else{
        if (file_exists("Upload-image/" . $_FILES['payment_image']['name'])) {
            $filename = $_FILES['payment_image']['name'];
            $_SESSION['status'] = "Image already Exists" . $filename;
            header('Location: c_ payment.php');} 
        else {
            $query = "INSERT INTO payment (full_name,bank_name,payment_image) VALUES ('$full_name','$bank','$image')";
            $query_run = mysqli_query($conn, $query);   
        if ($query_run) {
            echo "<script>alert('You have successfully payment')</script>";
            require_once '../Web-Project/c_ payment.php';} 
        else{
            echo "<script>alert('You have un-successfully payment')</script>";
            require_once '../Web-Project/c_ payment.php';}
        }
    }
}







