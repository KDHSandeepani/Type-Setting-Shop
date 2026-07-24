<?php
include "config.php";
$id = $_GET["id"];

if (isset($_POST['order_btn'])) {
    $item_name = $_POST['item_name'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $mobile_no = $_POST['mobile_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    $document_file = $_FILES['document_file']['name'];
    $order_result = $_POST['order_result'];

  $sql = "UPDATE `orderes` SET `item_name`='$item_name',`full_name`='$full_name',`email`='$email',`mobile_no`='$mobile_no',`whatsapp_no`='$whatsapp_no',`order_result`='$order_result' WHERE id = $id";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    header("Location:admin _order.php?msg=Data updated successfully");
  } else {
    echo "Failed: " . mysqli_error($conn);
  }
}

?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <title>PHP CRUD Application</title>
  <link href="admin_order_upate.css" rel="stylesheet">
</head>

<body>

        <main class="table">

  <div class="container">
    <div class="text-center mb-4">
        <h3><b><br>Edit User Order Information</b></h3> Click update after changing any information
      
    </div>

    <?php
    $sql = "SELECT * FROM `orderes` WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

    <div class="container d-flex justify-content-center">
      <form action="" method="post">
        <div class="mb-3">
                        <label class="form-label">Item Name:</label>
                        <input type="text" class="form-control" name="item_name" value="<?php echo $row["item_name"] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Full Name:</label>
                        <input type="text" class="form-control" name="full_name" value="<?php echo $row["full_name"] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email:</label>
                        <input type="email" class="form-control" name="email" value="<?php echo $row["email"] ?>">
                    </div>

                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Mobile_Number:</label>
                            <input type="number" class="form-control" name="mobile_no" value="<?php echo $row["mobile_no"] ?>">
                        </div>

                        <div class="col">
                            <label class="form-label">Whatsapp_Number:</label>
                            <input type="number" class="form-control" name="whatsapp_no" value="<?php echo $row["whatsapp_no"] ?>">
                        </div>
                    </div>
                    <div class="col">
                            <label class="form-label">Document - File:</label>
                            <input type="file" class="form-control" name="document_file" value="<?php echo $row["document_file"] ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Order_Result:</label>
                        <input type="text" class="form-control" name="order_result" value="<?php echo $row["order_result"] ?>">
                    </div>

        <div>
          <button type="submit" class="btn btn-outline-warning" name="order_btn">Update</button>
          <a href="admin _order.php" class="btn btn-outline-danger"">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        </main>
</body>

</html>