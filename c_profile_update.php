<?php

include "./config.php";

if (isset($_POST['submit_btn'])) {
    
    $full_name = $_POST['full_name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $mobile_no = $_POST['mobile_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    

    $sql = "UPDATE register SET full_name='$full_name',address='$address',mobile_no='$mobile_no' WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo '<script>alert("Data Updated")</script>';
        require_once '../Web-Project/c_index.php';
          
    } else {
        echo '<script>alert("Data Not Updated")</script>';
          require_once '../Web-Project/c_profile_update_edit.php';
    }
}
?>