<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <script src="vendor/bootstrap-3.4.1-dist/jquery-1.12.4.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-3.4.1-dist/js/bootstrap.min.js" type="text/javascript"></script>
        <link href="vendor/bootstrap-3.4.1-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <title>Vision Art Type Setting</title>
    <link href="C_payment.css" rel="stylesheet" type="text/css"/>
    </head>
    
    <!<!-- navbar -->
    
            <section id="nav-bar">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <i class="fa fa-bars"></i>
                        </button>
                        <img src=" img/VA _Logo.jpeg " height="60px" width="60px" class="img-rounded"  
                             <h1> <b> VISION ART Type Setting</b> </h1>
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav navbar-right">
                            <li class="nav-item">
                                <a class="nav-link active">LOGIN & REGISTER</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="c_index.php">BACK</a>
                            </li>
                        </ul>
                    </div>
                </div>               
            </nav>      
        </section> 
    <!--- Now let us start the coding of the account-page---> 
    <div class="account-page">
        <div class="form-box">
            <img src="img/payment.png" class="avatar">
            <h1><b>Payment Here</b></h1>
            
            <!-- form-box & payment-form -->
            <form action="c_ payment_ insert.php" method="POST" onblur="validate()" enctype="multipart/form-data">  
                <div class="form-group">
                    <label for ="">Full Name</label>
                    <input type="text" name="full_name" required class="form-control" placeholder="Enter Your Name"
                    id="Name" onblur="namevalidation()"> <div id="nameError"></div>
                </div> 
                <div class="form-group">
                    <label for ="">Deposit of Bank Name </label>
                    <input type="text" name="bank_name" required class="form-control" id="Bank_name"
                    placeholder="Enter Deposit of Bank Name" onblur="bank_namevalidation() "> 
                    <div id="Bank_nameError"></div>
                </div> 
                
                <div class="form-group">
                    <label for ="">Payment Slip</label>
                    <input type="file" name="payment_image" required class="form-control" id="file"
                    placeholder="Enter Payment Slip" onblur="image_filevalidation()"> 
                    <div id="file_typeError"></div>
                </div>   
                
                <div>
                    <b><button type='submit' name="save_image" class='submit-btn'>Pay</button></b>&nbsp;&nbsp;&nbsp;                                       &nbsp;&nbsp;
                    <b><button type='reset'class='submit-btn'>Cancel </button></b>
                </div>
            </form>              
        </div>
    </div>
            <script src="validation.js" type="text/javascript"></script>
</body>
</html>