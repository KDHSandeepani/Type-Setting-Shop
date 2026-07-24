<?php
include "config.php";
$id = $_GET["id"];

if (isset($_POST['save_image'])) {
    $full_name = $_POST['full_name'];
    $bank = $_POST['bank_name'];
    $image = $_FILES['payment_image']['name'];
    $payment_result = $_POST['payment_result'];

  $sql = "UPDATE `payment` SET `full_name`='$full_name',`bank_name`='$bank',`payment_result`='$payment_result' WHERE id = $id";
  $result = mysqli_query($conn, $sql);
  if ($result) {
    header("Location:admin_ payment.php?msg=Data updated successfully");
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
  <link href="admin_payment_update_style.css" rel="stylesheet">
</head>

<body>
<main class="table">

  <div class="container">
    <div class="text-center mb-4">
        <h3><b><br>Edit User Payment Information</b></h3> Click update after changing any information
      
    </div>

    <?php
    $sql = "SELECT * FROM `payment` WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

    <div class="container d-flex justify-content-center">
      <form action="" method="post" style="width:40vw; min-width:100px;">
                    <div class="mb-3">
                        <label class="form-label">Full Name:</label>
                        <input type="text" class="form-control" name="full_name" value="<?php echo $row["full_name"] ?>">
                    </div>
          
                    <div class="mb-3">
                        <label class="form-label">Deposit of Bank Name:</label>
                        <input type="text" class="form-control" name="bank_name" value="<?php echo $row["bank_name"] ?>">
                    </div>
          
                    <div class="mb-3">
                        <label class="form-label">Payment Slip:</label>
                        <input type="file" class="form-control" name="payment_image" value="<?php echo $row["payment_image"] ?>">
                    </div>
          
                    <div class="mb-3">
                        <label class="form-label">Payment_Result:</label>
                        <input type="text" class="form-control" name="payment_result" value="<?php echo $row["payment_result"] ?>">
                    </div>

        <div> 
          <button type="submit" class="btn btn-outline-warning" name="save_image">Update</button>
          <a href="admin_ payment.php" class="btn btn-outline-danger">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</main>
</body>

</html>