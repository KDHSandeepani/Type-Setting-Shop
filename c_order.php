

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <script src="vendor/bootstrap-3.4.1-dist/jquery-1.12.4.min.js" type="text/javascript"></script>
        <script src="vendor/bootstrap-3.4.1-dist/js/bootstrap.min.js" type="text/javascript"></script>
        <link href="vendor/bootstrap-3.4.1-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
        <link href="vendor/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css"/>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

        <title>Vision Art Type Setting</title>
        <link href="c_order.css" rel="stylesheet" type="text/css"/>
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
                             <<h2>VISION ART Type Setting</h2><!-- comment -->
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
            <img src="img/order.png" class="avatar">
            <h1><b>Order Here</b></h1>
                
            <form action="c_order_ insert.php" method="POST" enctype="multipart/form-data">

                <div class="form-group">
                    <label for ="">Item Name</label>
                    <input type="text" name="item_name" required class="form-control" placeholder="Enter Item Name" 
                    id="Item_name" onblur="item_namevalidation()"> <div id="Item_nameError"></div>
                </div> 
                <div class="form-group">
                    <label for ="">Full Name</label>
                    <input type="text" name="full_name" required class="form-control" placeholder="Enter Your Name"
                    id="Name" onblur="namevalidation()"> <div id="nameError"></div>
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
                    <label for ="">Document - File</label>
                    <input type="file" name="document_file" required class="form-control"  
                    placeholder="Pleace Enter Your Document - File">
                </div> 
                <div>
                    <b><button type='submit' class='submit-btn' name="order_btn">Order</button></b>&nbsp;&nbsp;&nbsp;                          &nbsp;&nbsp;
                   <!--  <b><button type='reset'class='submit-btn'>Cancel</button></b> -->
                   <b><button type='reset'class='submit-btn'>Cancel</button></b>
                </div>
            
                </form>              
        </div>
    </div>
            <script src="validation.js" type="text/javascript"></script>
</body>
</html>