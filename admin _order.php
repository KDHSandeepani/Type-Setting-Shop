<?php
include "config.php";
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

        <title>Vision Art Type Setting</title>
        <link href="admin_style.css" rel="stylesheet">
    </head>

    <body>
        <main class="table">
            <section class="table__header">
                <h4>Customer's Registered Order</h4>
                <div 
                    <li><a class="nav-link active" href="admin_index.php"> BACK</a></li>
                </div>
            </section>

            <div class="container">
                <?php
                if (isset($_GET["msg"])) {
                    $msg = $_GET["msg"];
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
                    ' . $msg . '
                     <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>';
                }
                ?>

            <section class="table__body">
                <table class="table table-hover text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Item_Name  </th>
                            <th scope="col">Full_Name  </th>
                            <th scope="col">Email</th>
                            <th scope="col">Mobile_no</th>
                            <th scope="col">Whatsapp_no</th>
                            <th scope="col">Document_file</th> 
                            <th scope="col">Order_Result</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM `orderes`";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                        
                        <tr>
                            <td><?php echo $row["id"] ?></td>
                            <td><?php echo $row["item_name"] ?></td>
                            <td><?php echo $row["full_name"] ?></td>
                            <td><?php echo $row["email"] ?></td>
                            <td><?php echo $row["mobile_no"] ?></td>
                            <td><?php echo $row["whatsapp_no"] ?></td>
                            <td><?php echo $row["document_file"] ?></td>
                            <td><?php echo $row["order_result"] ?></td>
                            
                            <td>
                                <a href="admin_order_upate.php?id=<?php echo $row["id"] ?>" class="link-dark"><i class="fa-solid fa-pen-to-square fs-5 me-3" style=color:#ffc107;> </i></a>
                                <a href="admin_order_deleted.php?id=<?php echo $row["id"] ?>" class="link-dark"><i class="fa-solid fa-trash fs-5" style=color:#dc3545;></i></a>
                            </td>
                        </tr>
                        
                        <?php
                            }
                        ?>
                        
                    </tbody>
                </table>
            </section>
                
            </div>

            <!-- Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

        </main>     
    </body>
</html>
