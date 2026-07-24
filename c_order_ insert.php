
<?php

require './config.php';

if (isset($_POST['order_btn'])) {
    $item_name = $_POST['item_name'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $mobile_no = $_POST['mobile_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    $document_file = $_FILES['document_file']['name'];
   

    $allowed_exttension = array('gif', 'docx', 'pdf', 'txt');
    $filename = $_FILES['document_file']['name'];
    $file_extension = pathinfo($filename, PATHINFO_EXTENSION);
    if (!in_array($file_extension, $allowed_exttension)) {
        $_SESSION['status'] = "You have allowed with only docx.pdf.txt";
        header('Location: c_order.php');
    } else {



        if (file_exists("document/" . $_FILES['document_file']['name'])) {
            $filename = $_FILES['document_file']['name'];
            $_SESSION['status'] = "Documnen already Exists" . $filename;
            header('Location: c_order.php');
        } else {

             
            
            $query = "INSERT INTO orderes (item_name,full_name,email,mobile_no,whatsapp_no,document_file) VALUES ('$item_name','$full_name','$email','$mobile_no','$whatsapp_no','$document_file')";
            $query_run = mysqli_query($conn, $query);

            if ($query_run) {
            echo "<script>alert('You have successfully Order')</script>";
            move_uploaded_file($_FILES["document_file"]["tmp_name"], "document/" . $_FILES ["document_file"]["name"]);
            require_once '../Web-Project/c_order.php';} 
        else{
            echo "<script>alert('You have un-successfully order')</script>";
            require_once '../Web-Project/c_order.php';}
        }
    }
}
