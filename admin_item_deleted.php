<?php
include "config.php";
$id = $_GET["id"];
$sql = "DELETE FROM `item_add` WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($result) {
  header("Location: admin_item.php?msg=Data deleted successfully");
} else {
  echo "Failed: " . mysqli_error($conn);
}