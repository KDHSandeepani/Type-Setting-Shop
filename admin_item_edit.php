<?php
include "config.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
    $item_name = $_POST['item_name'];
    $sinhala_price = $_POST['sinhala_price'];
    $english_price = $_POST['english_price'];

    $sql = "UPDATE `item_add` SET `item_name`='$item_name',`sinhala_price`='$sinhala_price',`english_price`='$english_price' WHERE id = $id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: admin_item.php?msg=Data updated successfully");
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
        <link href="admin_item.css" rel="stylesheet">
    </head>

    body>
    <main class="table">
        <div class="container">
            <div class="text-center mb-4"><br><br>
                <h3>Add New Item and Price</h3>
                Complete the form below to add a new user
            </div>

                <?php
    $sql = "SELECT * FROM `item_add` WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

            
            <div class="container d-flex justify-content-center">
                <form action="" method="post" style="width:50vw; min-width:300px;">
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Item Name:</label>
                            <input type="text" class="form-control" name="item_name" value="<?php echo $row["item_name"] ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="col">
                            <label class="form-label">Sinhala Price:</label>
                            <input type="text" class="form-control" name="sinhala_price" value="<?php echo $row["sinhala_price"] ?>">
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="col">
                            <label class="form-label">English Price:</label>
                            <input type="text" class="form-control" name="english_price" value="<?php echo $row["english_price"] ?>">
                        </div>

                    </div>

                    <div>
                        <button type="submit" class="btn btn-outline-warning"  name="submit">Save</button> 
                        <a href="admin_item.php" class="btn btn-outline-danger">Cancel</a>
                    </div>
                </form>

            </div>

            <!-- Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
            </<main>
                </body>

                </html>