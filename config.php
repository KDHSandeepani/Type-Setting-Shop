<?php

$servername="localhost";
$username="root";
$password="";
$database="vision_art_type_setting";

//create connection
$conn = new mysqli($servername, $username, $password, $database);

//check connection and get connection to $conn variable
if($conn->connect_error){
    die("connection Failed:".$conn->connect_error);
     }

