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
            <a href="cart.php"><i class="fas  fa-shopping-bag"></i></a>
             <a href="account.php"><i class="fas  fa-user"></i></a> 
        </li>
        
        
        
      </ul>
      
    </div>
  </div>
</nav>

<!-- home -->
<section id="home">
  <div class="container">
    <h5>New ARRIVALS</h5>
    <h1><span>Best Prices </span> This Season</h1>
    <p>Our Shop offers the best product for the most affordable prices</p>
    <button>Shop Now</button>
  </div>
</section>


<!-- Brand -->
<section class="container" id="brand">
  <div class="rows">
    <img class="img-fluid col-lg-3 clo-md-6 col-sm-12" src="assests/imgs/brand1.png"/>
    <img class="img-fluid col-lg-3 clo-md-6 col-sm-12" src="assests/imgs/brand2.png"/>
    <img class="img-fluid col-lg-3 clo-md-6 col-sm-12" src="assests/imgs/brand3.png"/>
    <img class="img-fluid col-lg-2 clo-md-4 col-sm-8" src="assests/imgs/brand4.png"/>
  </div>
</section>


<!-- New -->
<section id="new" class="w-100">
  <div class="row p-0 n-0">
    <!-- One -->
    <div class="col-lg-4 col-md-6 col-sm-12 p-0">
      <div class="image-container">
        <img class="img-fluid" src="assests/imgs/f1.png" alt="Awesome Shoes" />
        <div class="details">
          <h2>Awesome Shoes</h2>
        </div>
        <div class="button-container">
          <button class="text-uppercase">Shop Now</button>
        </div>
      </div>
    </div>
    <!-- Two -->
    <div class="col-lg-4 col-md-6 col-sm-12 p-0">
      <div class="image-container">
        <img class="img-fluid" src="assests/imgs/f2.png" alt="Awesome Jackets" />
        <div class="details">
          <h2>Awesome Jackets</h2>
        </div>
        <div class="button-container">
          <button class="text-uppercase">Shop Now</button>
        </div>
      </div>
    </div>
    <!-- Three -->
    <div class="col-lg-4 col-md-6 col-sm-12 p-0">
      <div class="image-container">
        <img class="img-fluid" src="assests/imgs/f3.png" alt="50% Off watches" />
        <div class="details">
          <h2>50% Off watches</h2>
        </div>
        <div class="button-container">
          <button class="text-uppercase">Shop Now</button>
        </div>
      </div>
    </div>
    <!-- End -->
  </div>
  </section>

<!-- PHP SNIPPITS -->

    <!-- featured -->
<section id="featured" class="my-5 pb-5">
    <div class="container text-center mt-5 py-5">
        <h3>Our Featured</h3>
        <hr class="mx-auto">
        <p>Here you can check our featured products</p>
    </div>
    <div class="row mx-auto container-fluid">

        <?php
        include('server/fpro.php');

        while ($row = $featured_products->fetch_assoc()) {
            
            $product_name = $row['product_name'];
            $product_price = $row['product_price'];
        ?>
            <div class="product text-center col-lg-3 col-md-4 col-sm-12">
                <img class="img-fluid mb-3 product-image" src="assests/imgs/<?php echo $row['product_image']; ?>" />
                <div class="star">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
                <h5 class="p-name"><?php echo $product_name; ?></h5>
                <h4 class="p-price">$<?php echo $product_price; ?></h4>
                <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>"><button class="buy-button">Buy Now</button></a>
            </div>
        <?php } ?>

    </div>
</section>

    
  <!-- Bannaer -->
    <section id="banner" class="my-5 py-5">
      <div class="container">
        <h4>MID SEASON SALE</h4>
        <h1>Autumn Collection <br>Up to 30% Off</h1>
        <button class="text-upppercase">Shop nom</button>
      </div>
    </section>




    <!-- clothes -->
    <section id="featured" class="my-5 ">
      <div class="container text-center mt-5 py-5">
        <h3>Dresses & Clothes</h3>
        <hr class="mx-auto">
        <p>Here you can check Clothes</p>
      </div>
      <div class="row mx-auto container-fluid">
      <?php
        include('server/clothes.php');

        while ($row = $clothes_products->fetch_assoc()) {
            
            $product_name = $row['product_name'];
            $product_price = $row['product_price'];
        ?>
        <div class="product text-center col-lg-3 col-md-4 col-sm-12">
            <img class="img-fluid mb-3 product-image" src="assests/imgs/<?php echo $row['product_image']; ?>" />
            <div class="star">
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
                <i class="fas fa-star"></i>
            </div>
            <h5 class="p-name"><?php echo $product_name; ?></h5>
            <h4 class="p-price">$<?php echo $product_price; ?></h4>
            <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>"><button class="buy-button">Buy Now</button></a>
        </div>
        
        
        <?php } ?>
      </div>
      
    </section>

<!-- Shoes -->
<section id="Shoes" class="my-5 ">
  <div class="container text-center mt-5 py-5">
    <h3>Shoes</h3>
    <hr class="mx-auto">
    <p>Here you can check out our Amazing Shoes</p>
  </div>
  <div class="row mx-auto container-fluid">
  <?php
        include('server/shoes.php');

        while ($row = $shoe_products->fetch_assoc()) {
            
            $product_name = $row['product_name'];
            $product_price = $row['product_price'];
        ?>
    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
      <img class="img-fluid mb-3 product-image" src="assests/imgs/<?php echo $row['product_image']; ?>" />
      <div class="star">
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
        <i class="fas fa-star"></i>
      </div>
      <h5 class="p-name"><?php echo $product_name; ?></h5>
      <h4 class="p-price">$<?php echo $product_price; ?></h4>
      <a href="<?php echo "single_product.php?product_id=". $row['product_id'];?>"><button class="buy-button">Buy Now</button></a>
    </div>
    
    <?php } ?>
  </div>
</section>    


<!-- watches -->
<section id="watches" class="my-5 ">
  <div class="container text-center mt-5 py-5">
    <h3>Best watches</h3>
    <hr class="mx-auto">
    <p>Here you can check out Unique watches</p>
  </div>
  <div class="row mx-auto container-fluid">
    <div class="product text-center col-lg-3 col-md-4 col-sm-12">
      <img class="img-fluid mb-3 product-image" src="assests/imgs/watch1.jpg" />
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
      <img class="img-fluid mb-3 product-image" src="assests/imgs/watch2.jpg" />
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
      <img class="img-fluid mb-3 product-image" src="assests/imgs/watch3.jpg" />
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
      <img class="img-fluid mb-3 product-image" src="assests/imgs/watch4.jpg" />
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