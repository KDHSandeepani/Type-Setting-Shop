<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <script src="vendor/bootstrap-3.4.1-dist/jquery-1.12.4.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-3.4.1-dist/js/bootstrap.min.js" type="text/javascript"></script>
        <link href="vendor/bootstrap-3.4.1-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
    <title>Vision Art Type Setting</title>
    <link href="Register.css" rel="stylesheet" type="text/css"/>
    </head>
    <body>
        <section id="nav-bar">
            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                                data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                            <i class="fa fa-bars"></i>
                        </button>
                        <img src=" img/VA _Logo.jpeg " height="60px" width="60px" class="img-rounded"  
                             <<h2> <b> &nbsp;&nbsp; VISION ART Type Setting</b></h2><!-- comment -->
                    </div>

                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav navbar-right">
                            <li class="nav-item">
                                <a class="nav-link active" href="#">LOGIN & REGISTER</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="index.php">Back</a>
                            </li>
                        </ul>
                    </div>
                </div>               
            </nav>      
        </section>  
    <!--- Now let us start the coding of the account-page---> 
    <div class="account-page">
        <div class="form-box">
            <img src="img/login & register.jpeg" class="avatar">
            <h1><b>Register Here</b></h1>
            <!-----Register--->
            <form action="register_insert.php" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label for ="">Full Name</label>
                <input type="text" name="full_name" required class="form-control" placeholder="Enter Your Name"  
                id="Name" onblur="namevalidation()"> <div id="nameError"></div>
            </div> 
            <div class="form-group">
                <label for ="">Address</label>
                <input type="text" name="address" required class="form-control" placeholder="Enter Your Address" 
                id="Address" onblur="addressvalidation()"> <div id="addError"></div>
            </div> 
            <div class="form-group">
                <label for ="">Email</label>
                <input type="text" name="email" required class="form-control" placeholder="Enter Your Email" 
                id="Email" onblur="emailvalidation()"> <div id="emailError"></div>
            </div> 
            <div class="form-group">
                <label for ="">Mobile_Number</label>
                <input type="text" name="mobile_no" required class="form-control" id="Num"
                placeholder="Enter Your Mobile_Number" onblur="numbervalidation()"> <div id="numError"></div>
            </div>
                
            <div class="form-group">
                <label for ="">Whatsapp_Number</label>
                <input type="text" name="whatsapp_no" required class="form-control" id="WNum"
                placeholder="Enter Your Whatsapp_Number" onblur="Wnumbervalidation()"> <div id="WnumError"></div>
            </div>
            <div class="form-group">
                <label for ="">Password</label>
                <input type="password" name="password" required class="form-control" id="password"  
                placeholder="Enter Your Password" onblur="passwordvalidation()"> <div id="passwordError"></div>
            </div>
            <div class="form-group">
                <label for ="">Conform_Password</label>
                <input type="password" name="Confirm_Passsword" required class="form-control" id="c_password" 
                placeholder="Enter Your Comfirm_Password" onblur="c_passwordvalidation()"> <div id="c_passwordError">
                </div>  
            </div>
            <div>
               <b><button type='submit'class='submit-btn' name="register_btn">Register</button></b>&nbsp;&nbsp;&nbsp;                                     &nbsp;&nbsp;
               <b><button type='reset'class='submit-btn'>Cancel</button></b>
            </div>
            
            </form>              
        </div>
    </div>
            <script src="validation.js" type="text/javascript"></script>
</body>
</html>

