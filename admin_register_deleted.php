<?php
require 'config.php';
$id = $_GET["id"];
$sql = "DELETE FROM `register` WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: admin_register.php?msg=Data deleted successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}