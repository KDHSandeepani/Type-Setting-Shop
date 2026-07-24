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
        <link href="c_profile_update_edit.css" rel="stylesheet">
        <title></title>
    </head>
    <body>
        <main class="table">
            <div class="container">
                <div class="text-center mb-4">
                    <br><br>
                    <h3>Edit User Profile Update Information</h3>
                    Click update after changing any information
                </div>

                <?php
                include "./config.php";
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                $email = $_SESSION['email'];
                $query = "SELECT * FROM register where email='$email'";
                $result = mysqli_query($conn, $query);
                $row = mysqli_fetch_array($result);
                ?>

                <div class="container d-flex justify-content-center">
                    <form action="c_profile_update.php" method="POST" style="width:50vw; min-width:300px;">
                        <div class="mb-3">
                            <label class="form-label">Full Name:</label>
                            <input type="text" class="form-control" name="full_name" value="<?php echo $row["full_name"] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email:</label>
                            <input type="email" class="form-control" name="email" value="<?php echo $row["email"] ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address:</label>
                            <input type="text" class="form-control" name="address" value="<?php echo $row["address"] ?>">
                        </div>

                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Mobile No:</label>
                                <input type="number" class="form-control" name="mobile_no" value="<?php echo $row["mobile_no"] ?>">
                            </div>

                            <div class="col">
                                <label class="form-label">Whatsapp No:</label>
                                <input type="number" class="form-control" name="whatsapp_no" value="<?php echo $row["whatsapp_no"] ?>">
                            </div>
                        </div>
                       <!-- <div class="row mb-3">
                            <div class="col">
                                <label class="form-label">Password:</label>
                                <input type="text" class="form-control" name="password" value="<?php echo $row["password"] ?>">
                            </div>

                            <div class="col">
                                <label class="form-label">Conform_Password:</label>
                                <input type="text" class="form-control" name="Confirm_Passsword" value="<?php echo $row["password"] ?>">
                            </div>
                        </div>-->

                        <div>
                            <button type="submit" class="btn btn-outline-warning" name="submit_btn">Update</button>
                            <a href="c_index.php" class="btn btn-outline-danger"">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
        </main>
    </body>
</html>

<?php
include "config.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
    $full_name = $_POST['full_name'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $mobile_no = $_POST['mobile_no'];
    $whatsapp_no = $_POST['whatsapp_no'];
    $password = $_POST['password'];
    $confirm_password = $_POST['Confirm_Passsword'];

    if ($password == $confirm_password) {

        $sql = "INSERT INTO `register` `full_name`='$full_name',`address`='$address',`email`='$email',`mobile_no`='$mobile_no',`whatsapp_no`='$whatsapp_no',`password`='$password' WHERE id = $id";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location:c_profile_update.php?msg=Data updated successfully");
        } else {
            echo "Failed: " . mysqli_error($conn);
        }
    }
}
?>
