<?php
include "./config.php";
?>

<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <script src="vendor/bootstrap-3.4.1-dist/jquery-1.12.4.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-3.4.1-dist/js/bootstrap.min.js" type="text/javascript"></script>
        <link href="vendor/bootstrap-3.4.1-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
        <link href="#" rel="stylesheet" type="text/css"/>
        <title>Vision Art Type Setting</title>
        <link href="item_table.css" rel="stylesheet" type="text/css"/>
    </head>
    <body>

        <!---nav-bar-->
        <section id="nav-bar">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <i class="fa fa-bars"></i>
                        </button>
                        <img src=" img/VA _Logo.jpeg " height="60px" width="60px" class="img-rounded"  
                             <h2> <b>&nbsp;&nbsp; VISION ART Type Setting</b> </h2>
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav navbar-right">
                            <li class="nav-item">
                                <a class="nav-link active">ITEM & PRICE </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="c_order.php">Order</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="c_index.php">Back</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </section> 
    <body>

        <div class="account-page">
            <div class="container">
                <table class="table table-hover text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Item Name</th>
                            <th scope="col">Sinhala Price</th>
                            <th scope="col">English Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM `item_add`";
                        $result = mysqli_query($conn, $sql);
                        while ($row = mysqli_fetch_assoc($result)) {
                            ?>
                            <tr>
                                <td><?php echo $row["id"] ?></td>
                                <td><?php echo $row["item_name"] ?></td>
                                <td><?php echo $row["sinhala_price"] ?></td>
                                <td><?php echo $row["english_price"] ?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>

            <!-- Bootstrap -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    </body>

</html>