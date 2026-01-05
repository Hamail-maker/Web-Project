<?php
include('server/connect.php');
if(isset($_GET['product_id'])){
  $product_id = $_GET['product_id'];
  $stmt = $conn->prepare("SELECT * FROM products WHERE product_id=?");
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $S_products = $stmt->get_result();
  
}
//No product id was located
else{
  header('location: index.php');
  exit();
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
              <a class="nav-link" href="index.php">Home</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="shop.php">Shop</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="#">Blog</a>
          </li>
  
          <li class="nav-item">
              <a class="nav-link" href="contact.html">Contact us</a>
          </li>
          <li class="nav-item">
              <a href="cart.php"><i class="fas  fa-shopping-bag"></i></a>
               <a href="account.php"><i class="fas  fa-user"></i></a> 
          </li>
          
          
          
        </ul>
        
      </div>
    </div>
  </nav>

<!-- Single -->
<section class="container single-product my-5 pt-5">
    <div class="row mt-5">
      <?php 
        while ($row = $S_products->fetch_assoc()) {
            
          $product_name = $row['product_name'];
          $product_price = $row['product_price'];
          $product_des = $row['product_description'];
        ?>
      

        <div class="col-lg-5 col-md-6 col-sm-12">
            <img class="img-fluid w-100 pb-1" src="assests/imgs/<?php echo $row['product_image']; ?>" id="main-img"/>
            <div class="small-img-group">
                <div class="small-img-col">
                    <img src="assests/imgs/<?php echo $row['product_image']; ?>" width="100%" class="small-img"/>
                </div>
                <div class="small-img-col">
                    <img src="assests/imgs/<?php echo $row['product_image2']; ?>" width="100%" class="small-img"/>
                </div>
                <div class="small-img-col">
                    <img src="assests/imgs/<?php echo $row['product_image3']; ?>" width="100%" class="small-img"/>
                </div>
                <div class="small-img-col">
                    <img src="assests/imgs/<?php echo $row['product_image4']; ?>" width="100%" class="small-img"/>
                </div>

            </div>
        </div>
          

        <div class="col-lg-6 col-md-12 col-12">
            <h6>Men/Shoes</h6>
            <h3 class="py-4"><?php echo $product_name; ?></h3>
            <h2>$<?php echo $product_price; ?></h2>
        <form method="POST" action="cart.php">
              <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>"/>
             <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>"/>
             <input type="hidden" name="product_name" value="<?php echo $product_name; ?>">
             <input type="hidden" name="product_price" value="<?php echo $product_price; ?>">

             <input type="number" name="product_quantity" value="1" max="5" min="1"/>
             <button class="buy-button" type="submit" name="add_to_cart">Add to Cart</button>
        </form>
            <h4 class="mt-5 mb-5">Product Details</h4>
            <span><?php echo $product_des; ?>
            </span>
        </div>
        
        <?php } ?>
    </div>
</section>

<!-- Related -->
<section id="related-products" class="my-5 pb-5">
    <div class="container text-center mt-5 py-5">
      <h3>Related Products</h3>
      <hr class="mx-auto">
    </div>
    <div class="row mx-auto container-fluid">
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3 product-image" src="assests/imgs/featurepro1.jpg" />
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name">Sports Shoes</h5>
        <h4 class="p-price">$199.5</h4>
        <button class="buy-button">Buy Now</button>
      </div>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3 product-image" src="assests/imgs/featurepro2.jpg" />
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name">Sports Shoes</h5>
        <h4 class="p-price">$199.5</h4>
        <button class="buy-button">Buy Now</button>
      </div>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3 product-image" src="assests/imgs/featurepro3.jpg" />
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name">Sports Shoes</h5>
        <h4 class="p-price">$199.5</h4>
        <button class="buy-button">Buy Now</button>
      </div>
      <div class="product text-center col-lg-3 col-md-4 col-sm-12">
        <img class="img-fluid mb-3 product-image" src="assests/imgs/featurepro4.jpg" />
        <div class="star">
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
          <i class="fas fa-star"></i>
        </div>
        <h5 class="p-name">Sports Shoes</h5>
        <h4 class="p-price">$199.5</h4>
        <button class="buy-button">Buy Now</button>
      </div>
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
          <img src="assests/imgs/clothes2.jpg" class="image-fluid w-25 h-100 m-2"/>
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
   <script>
   var mainimg = document.getElementById("main-img");
   var smallimg = document.getElementsByClassName("small-img");
   
   for(let i=0; i<4; i++){
    smallimg[i].onclick = function(){
    mainimg.src = smallimg[i].src;
   }
   }
   
   </script>
</body>
</html>