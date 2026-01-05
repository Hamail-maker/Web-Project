<?php
session_start();
include('server/connect.php');
if(isset($_POST['register'])){

  $name = $_POST['name'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirmpassword = $_POST['confirmpassword'];
  if($password!=$confirmpassword){
    header('location:register.php?error=password dont match');
  }
  else if(strlen($password) <6){
    header('location: register.php?error=password must be at least 6 characters');
  }

  else{
          $stmt1 = $conn->prepare("SELECT *FROM users WHERE user_email=?");
          $stmt1->bind_param('s',$email);
          $stmt1->execute();
          $stmt1->bind_result($num_rows);
          $stmt1->store_result();
          $stmt1->fetch();

          if($num_rows !=0){
          header('location: register.php?error=user with this gmail already registerd');
          }
          else{
            $stmt = $conn->prepare("INSERT INTO users (user_name,user_email,user_password)
                                VALUES (?,?,?)");
            $stmt->bind_param('sss',$name,$email,md5($password));
            
            if($stmt->execute()){
              $user_id = $stmt->insert_id;
              $_SESSION['user_id'] = $user_id;
              $_SESSION['user_email'] = $email;
              $_SESSION['user_name'] = $name;
              $_SESSION['logged in'] = true ;
              header('location: account.php?register=You registerd successfully');
            }else{
              header('location:register.php?error=could not created account');
            }
         
         
         
         
          }


         
  }
}else if(isset($_SESSION['logged in'])){
  header('location: account.php');
  exit;
}









?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" integrity="sha384-DyZ88mC6Up2uqS4h/KRgHuoeGwBcD4Ng9SiP4dIRy0EXTlnuz47vAwmeGwVChigm" crossorigin="anonymous"/>
    <link rel="stylesheet" href="assests/css/style.css">
    
</head>
<body>

  <!-- Navbar -->

  <nav class="navbar navbar-expand-lg bg-white py-3 fixed-top">
    <div class="container">
      <img class="logo" src="assests/imgs/logo.png" alt="">
      <h2 class="brand">Sugar</h2>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse nav-buttons" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          
          <li class="nav-item">
              <a class="nav-link" href="index.html">Home</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="shop.html">Shop</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="#">Blog</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact us</a>
          </li>
          <li class="nav-item">
              <a href="cart.html"><i class="fas  fa-shopping-bag"></i></a>
               <a href="account.html"><i class="fas  fa-user"></i></a> 
          </li>
          
          
          
        </ul>
        
      </div>
    </div>
  </nav>
  
<!-- Register -->
<section class="my-5 py5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="form-weight-bold">Register</h2>
        <hr class="mx-auto">
    </div>
    <div class="mx-auto container">
        <form id="register-form" method="POST" action="register.php">
          <p style="color: red;" ><?php if(isset($_GET['error'])) {echo $_GET['error'];} ?></p>
            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" id="register-name"name="name" placeholder="Name" required/>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" class="form-control" id="register-email"name="email" placeholder="Email" required/>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" id="register-password"name="password" placeholder="password" required/>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" class="form-control" id="register-confirm-password"name="confirmpassword" placeholder="Confirm-password" required/>
            </div>
            <div class="form-group">
                
                <input type="submit" class="btn" id="register-btn"name="register" value="Register"/>
            </div>
            <div class="form-group">
                <a id="login-url" href="login.php" class="btn">Do you have Account? Login</a>
            </div>
        </form>
    </div>
</section>





<!-- Footer -->
<footer class="mt-5 py-5">
    <div class="row container mx-auto pt-5">
      <div class="footer-1 col-lg-3 col-md-6 col-sm-12">
        <img class="logo" src="assests/imgs/logo.png"/>
        <p class="pt-3">We provide the best products for the most affordable prices</p>
      </div>
      <div class="footer-1 col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Featured</h5>
        <ul class="text-uppercase">
          <li>
            <a href="#">men</a>
          </li>
          <li>
            <a href="#">women</a>
          </li>
          <li>
            <a href="#">girls</a>
          </li>
          <li>
            <a href="#">boys</a>
          </li>
          <li>
            <a href="#">new arrivals</a>
          </li>
          <li>
            <a href="#">clothes</a>
          </li>
        </ul>
      </div>
  
      <div class="footer-1 col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Contact us</h5>
        <div>
          <h6 class="text-uppercase">Address</h6>
          <p>123 Street,City</p>
        </div>
        <div>
          <h6 class="text-uppercase">Phone no</h6>
          <p>12345678911</p>
        </div>
        <div>
          <h6 class="text-uppercase">E-mail</h6>
          <p>ex@gmail.com</p>
        </div>
      </div>
      <div class="footer-1 col-lg-3 col-md-6 col-sm-12">
        <h5 class="pb-2">Instagram</h5>
        <div class="row">
          <img src="assests/imgs/featurepro1.jpg" class="image-fluid w-25 h-100 m-2"/>
          <img src="assests/imgs/shoe2.jpg" class="image-fluid w-25 h-100 m-2"/>
          <img src="assests/imgs/clothes3.jpg" class="image-fluid w-25 h-100 m-2"/>
          <img src="assests/imgs/clothes4.jpg" class="image-fluid w-25 h-100 m-2"/>
        </div>
      </div>
    </div>
  
  
    <div class="copyright mt-5">
      <div class="row container mx-auto">
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <img src="assests/imgs/payment.png" />
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4 ">
          <p>eCommerce @ 2028 All Rights Reserved</p>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
    </div>
   </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.min.js" integrity="sha384-Y4oOpwW3duJdCWv5ly8SCFYWqFDsfob/3GkgExXKV4idmbt98QcxXYs9UoXAB7BZ" crossorigin="anonymous"></script>
</body>
</html>