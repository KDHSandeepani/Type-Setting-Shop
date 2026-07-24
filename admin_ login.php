<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <script src="vendor/bootstrap-3.4.1-dist/jquery-1.12.4.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-3.4.1-dist/js/bootstrap.min.js" type="text/javascript"></script>
        <link href="vendor/bootstrap-3.4.1-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>

        <title>Vision Art Type Setting</title>
        <link href="Login.css" rel="stylesheet" type="text/css"/>
    </head>
    
    <body>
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
                        <h2> <b>&nbsp;&nbsp; VISION ART Type Setting</b> </h2>
                </div>

                <!-- Collect the nav links, forms, and other content for toggling -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <ul class="nav navbar-nav navbar-right">
                        <li class="nav-item">
                            <a class="nav-link active">ADMIN LOGIN & REGISTER</a>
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
            <h1><b>Login Here</b></h1>

            <!-- form-box & register-form -->
            <form action="admin _ login_insert.php" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for ="">Email</label>
                    <input type="text" name="email" required class="form-control" placeholder="Enter Your Email" 
                    id="Email" onblur="emailvalidation()"> <div id="emailError"></div>
                </div>           
                
                <div class="form-group">
                    <label for ="">Password</label>
                    <input type="password" name="password" required class="form-control" placeholder="Enter Your Password"
                    id="password" onblur="passwordvalidation()"> <div id="passwordError"></div>
                </div>
                
                <div>
                    <b><button type='submit'class='submit-btn' name="login_btn">Login</button></b>&nbsp;&nbsp;&nbsp;&nbsp;              &nbsp;
                    <b><button type='reset'class='submit-btn'>Cancel</button></b>
                </div>
            </form>              
        </div>
    </div>
    
    <script src="validation.js" type="text/javascript"></script>
    
    </body>
</html>
