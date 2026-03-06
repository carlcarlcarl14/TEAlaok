<?php
require_once('database.php');
session_start();

if (!isset($_SESSION['id'])) {
   header("Location: login.php");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Website</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="style.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
</head>

<body>
   <!--NAVBAR-->
   <nav class="navbar navbar-expand-lg bg-warning fixed-top">
      <div class="container-fluid">
         <a class="navbar-brand">
            <img src="./admin/logo.jpg" width="50px" height="50px" alt="TEAlaok" class="rounded-circle">
         </a>
         <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
            <span class="navbar-toggler-icon"></span>
         </button>
         <div class="collapse navbar-collapse" id="collapsibleNavbar">
            <ul class="navbar-nav ">
               <li class="nav-item">
                  <a href="#home" class="nav-link">Home</a>
               </li>
               <li class="nav-item">
                  <a href="#about" class="nav-link">About</a>
               </li>
               <li class="nav-item">
                  <a href="#products" class="nav-link">Products</a>
               </li>
               <!-- <li class="nav-item">
                  <a href="#review" class="nav-link">Review</a>
               </li> -->
               <li class="nav-item">
                  <a href="#order" class="nav-link">Order</a>
               </li>
               <li class="nav-item">
                  <a href="#team" class="nav-link">Team</a>
               </li>
            </ul>

            <ul class="navbar-nav ms-auto">
               <li class="nav-item">
                  <!--SEARCH BAR-->
                  <!-- <div class="search-box">
                     <input class="search-text mt-1" type="text" name="" placeholder="Type to search">
                     <a class="search-btn mb-2">
                        <i class="fas fa-search"></i>
                     </a>
                  </div> -->
               <li class="nav-item">
                  <a href="logout.php" type="button" class="btn btn-danger">Logout</a>
               </li>
               </li>
            </ul>
         </div>
      </div>
   </nav>
   <!--CAROUSEL -->
   <div id="home" class="carousel slide carousel-fade">
      <div class="carousel-indicators">
         <button type="button" data-bs-target="#home" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
         <button type="button" data-bs-target="#home" data-bs-slide-to="1" aria-label="Slide 2"></button>
         <button type="button" data-bs-target="#home" data-bs-slide-to="2" aria-label="Slide 3"></button>
      </div>
      <div class="carousel-inner">
         <div class="carousel-item active">
            <img src="milktea1.jpg" class="d-block w-100 " style="filter: brightness(0.4)">
            <div class="carousel-caption">
               <h5>The Art of Milk Tea</h5>
               <p>Dive into the health benefits of drinking milk tea, backed by scientific studies and nutritional facts.</p>
               <p><a href="#products" role="button" class="btn btn-warning">Order now</a></p>
            </div>
         </div>
         <div class="carousel-item">
            <img src="milktea2.jpg" class="d-block w-100 " style="filter: brightness(0.4)">
            <div class="carousel-caption">
               <h5>Taste the Best</h5>
               <p>Be one of many Customers who really satisfied and enjoy Milk Tea 'till last sip!</p>
               <p><a href="#products" role="button" class="btn btn-warning">Order now</a></p>
            </div>
         </div>
         <div class="carousel-item">
            <img src="milktea3.jpg" class="d-block w-100 " style="filter: brightness(0.4)">
            <div class="carousel-caption">
               <h5>Popular Milk Tea Brands</h5>
               <p>introduce some of the most popular milk tea brands globally and their signature drinks.</p>
               <p><a href="#products" role="button" class="btn btn-warning">Order now</a></p>
            </div>
         </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#home" data-bs-slide="prev">
         <span class="carousel-control-prev-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#home" data-bs-slide="next">
         <span class="carousel-control-next-icon" aria-hidden="true"></span>
         <span class="visually-hidden">Next</span>
      </button>
   </div>

   <!--HOME SECTION-->
   <section id="#home" class="home section-padding">
      <div class="container">
         <div class="row justify-content-center align-items-center">
            <div class="col-10 col-lg-5 col-md-5 col-sm-5  pe-lg-5 mt-md-5">
               <div class="home-text">
                  <h1 class="text-center">Get Fresh Milktea</span><br> in <span class="font-title text-warning">TEAlaok</span></h1>
                  <p>Experience the simplicity of obtaining refreshing milktea. Our service ensures a hassle-free process, delivering invigorating beverages right to your doorstep. Enjoy milktea, the easy way.</p>
               </div>
            </div>
            <div class="col-10 col-md-5 col-lg-5 col-sm-5">
               <img src="home-img.jpg"  class="mx-auto d-block">
            </div>
         </div>
      </div>
   </section>

   <!--NEW PRODUCTS-->
   <section class="best-sellers section-padding">
      <div class="container">
         <h1 class="text-center">Our <span class="font-title text-warning">New Products</span></h1>
         <div class="row justify-content-center mt-5">
            <?php
            $sql = "SELECT * FROM products ORDER BY product_id DESC LIMIT 3";
            $query = mysqli_query($conn, $sql);
            if ($query) {
               while ($row = mysqli_fetch_assoc($query)) {
                  $product_img = $row['product_img'];
                  echo '<div class="col-10 col-md-3 col-lg-3 text-center pb-2">
                           <img src="./admin/upload/'.$product_img.'" height="150px" width="150px" class="mb-2">
                           <h4>'.$row['product_name'].'</h4>
                        </div>';
               }
            }
            ?>
         </div>
         <a class="btn btn-warning mt-3 mx-auto d-block" href="#products">Order Now</a>
      </div>
   </section>

   <!--ABOUT SECTION-->
   <section id="about" class="about section-padding">
      <div class="container">
         <div class="row justify-content-center align-items-center">
            <div class="col-lg-5 col-md-5 col-10 col-sm-5">
               <div class="about-img">
                  <img src="about-img.jpg" class="mx-auto d-block">
               </div>
            </div>
            <div class="col-lg-5 col-md-5 col-10 col-sm-5 mt-md-5">
               <div class="about-text">
                  <h1 class="text-center"><span class="text-warning font-title font-title">About </span>Us</h1>
                  At Tealaok, we’re more than just a milk tea brand. We’re a community of tea lovers, united by our passion for quality, taste, and authenticity. Our journey began with a simple desire: to bring the rich, diverse flavors of milk tea to the world. Today, we’re proud to offer a wide range of unique, handcrafted milk tea beverages, each one a testament to our commitment to quality and innovation. Our teas are sourced from the finest plantations around the world, ensuring that every sip you take is a journey of flavor and delight.
               </div>
               <a type="button" class="btn btn-warning mt-3" href="#products">Order Now</a>
            </div>
         </div>
      </div>
   </section>

   <!--PRODUCT SECTION-->

   <section id="products" class="products section-padding">
      <div class="container">
         <h1 class="text-center pb-3">Our <span class="text-warning font-title">Products</span></h1>
         <div class="row justify-content-center g-3">
            <?php
            $sql = "SELECT * FROM products";
            $query = mysqli_query($conn, $sql);
            if ($query) {
               while ($row = mysqli_fetch_assoc($query)) {
                  $product_id = $row['product_id'];
                  $product_name = $row['product_name'];
                  $product_description = $row['product_description'];
                  $product_price = $row['product_price'];
                  $product_img = $row['product_img'];
                  echo '<div class="col-8 col-md-5 col-lg-3">
                           <div class="card text-center p-3 mb-3 h-100">
                              <img src="./admin/upload/' . $product_img . '" class="card-img-top mx-auto d-block">
                              <i class="fa-solid fa-heart icon-heart"></i>
                              <div class="card-body">
                                 <h3 class="card-title text-warning">' . $product_name . '</h3>
                                 <p class="card-text">' . $product_description . '</p>
                                 <h6><b><i class="fa-solid fa-peso-sign"></i>' . $product_price . '</b></h6>
                                 <a href="#order" class="btn btn-dark px-3" role="button">Order Now</a>
                              </div>
                           </div>
                        </div>';
               }
            }

            ?>



         </div>
      </div>
   </section>

   <!--REVIEW SECTION-->
   <!-- <section id="review" class="review section-padding">
      <div class="container">
         <h1 class="text-center pb-5">Customers <span class="text-warning font-title">Review</span></h1>
         <div class="row">

            <div class="col-12 col-md-6 col-lg-3 mb-5 mb-md-3">
               <div class="card text-center px-3 mb-3 pt-3 mt-md-5">
                  <div class="review-profile">
                     <img src="eliza.jpg" class="card-img-top rounded-circle">
                  </div>
                  <div class="card-body">
                     <h3 class="card-title">Ma. Eliza Loquinte</h3>
                     <div class="review-icon text-warning">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                     </div>
                     <div class="review-social">
                        <i class="fa-brands fa-facebook-f px-1"></i>
                        <i class="fa-brands fa-twitter px-1"></i>
                        <i class="fa-brands fa-instagram px-1"></i>
                        <i class="fa-brands fa-linkedin-in px-1"></i>
                     </div>
                     <p class="card-text text-start">“The flavors are perfectly balanced - the creaminess of the milk complements the aromatic tea beautifully. Each sip is a delightful burst of flavor that leaves you wanting more. The boba pearls add a fun, chewy texture that enhances the overall experience. I’m always looking forward to my next visit. This is a must-try for everyone!”</p>
                  </div>
               </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3 mb-5 mb-md-3">
               <div class="card text-center px-3 mb-3 pt-3 mt-md-5">
                  <div class="review-profile">
                     <img src="ashly.jpg" class="card-img-top rounded-circle">
                  </div>
                  <div class="card-body">
                     <h3 class="card-title">Ashly Matos</h3>
                     <div class="review-icon text-warning">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                     </div>
                     <div class="review-social">
                        <i class="fa-brands fa-facebook-f px-1"></i>
                        <i class="fa-brands fa-twitter px-1"></i>
                        <i class="fa-brands fa-instagram px-1"></i>
                        <i class="fa-brands fa-linkedin-in px-1"></i>
                     </div>
                     <p class="card-text text-start">“The milk tea here is simply the best! It has a rich, authentic taste that you won’t find anywhere else. The sweetness is just right, and the boba pearls are so chewy and sweet, adding an extra layer of enjoyment to every sip. It’s a treat I indulge in whenever I can. The satisfaction it brings is unparalleled. I highly recommend it to all milk tea enthusiasts!”</p>
                  </div>
               </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3 mb-5 mb-md-3">
               <div class="card text-center px-3 mb-3 pt-3 mt-md-5">
                  <div class="review-profile">
                     <img src="arjay.jpg" class="card-img-top rounded-circle">
                  </div>
                  <div class="card-body">
                     <h3 class="card-title">Arjay Ungab</h3>
                     <div class="review-icon text-warning">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                     </div>
                     <div class="review-social">
                        <i class="fa-brands fa-facebook-f px-1"></i>
                        <i class="fa-brands fa-twitter px-1"></i>
                        <i class="fa-brands fa-instagram px-1"></i>
                        <i class="fa-brands fa-linkedin-in px-1"></i>
                     </div>
                     <p class="card-text text-start">“I’m a huge fan of their milk tea! It’s incredibly creamy and refreshing, making it the perfect drink for any time of the day. The quality is consistently excellent, and it never fails to brighten up my day. The staff is also friendly and efficient, adding to the overall positive experience. This milk tea is a must-try for all beverage lovers!”</p>
                  </div>
               </div>
            </div>

            <div class="col-12 col-md-6 col-lg-3 mb-5 mb-md-3">
               <div class="card text-center px-3 mb-3 pt-3 mt-md-5">
                  <div class="review-profile">
                     <img src="cyle.jpg" class="card-img-top rounded-circle">
                  </div>
                  <div class="card-body">
                     <h3 class="card-title">Cyle Emwin Paquibot</h3>
                     <div class="review-icon text-warning">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                     </div>
                     <div class="review-social">
                        <i class="fa-brands fa-facebook-f px-1"></i>
                        <i class="fa-brands fa-twitter px-1"></i>
                        <i class="fa-brands fa-instagram px-1"></i>
                        <i class="fa-brands fa-linkedin-in px-1"></i>
                     </div>
                     <p class="card-text text-start">“Their milk tea is a game-changer! It’s incredibly flavorful and the texture is smooth and satisfying. The boba pearls are cooked to perfection - chewy and sweet. The staff is also friendly and the service is fast. It’s my go-to comfort drink. Every visit feels like a treat, and I can’t wait for my next cup. If you’re a fan of milk tea, this place is a must-visit!”</p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section> -->

   <!--ORDER SECTION-->
   <section id="order" class="order section-padding d-flex align-items-center">
      <div class="container">
         <h1 class="text-center"><span class="text-warning font-title">Order </span>Now</h1>
         <div class="row justify-content-center align-items-center">
            <div class="col-8 col-lg-5 pb-1">
               <img src="order.jpg" class=" image-fluid mx-auto d-block">
            </div>
            <div class="col-10 col-lg-7">

               <form action="index.php" method="POST" enctype="multipart/form-data">
                  <?php
                  include_once('database.php');
                  if (isset($_POST['customer_order'])) {
                     $first_name = $_POST['first_name'];
                     $last_name = $_POST['last_name'];
                     $contact_number = $_POST['contact_number'];
                     $address = $_POST['address'];
                     $ordered_products = $_POST['order'];
                     $quantity = $_POST['quantity'];

                     $sql = "INSERT INTO orders (first_name, last_name, contact_number, address, ordered_products, quantity) VALUES('$first_name', '$last_name', '$contact_number', '$address', '$ordered_products', '$quantity')";
                     $query = mysqli_query($conn, $sql);
                     if ($query) {
                        echo '<script>alert("Odered successfully!");</script>';
                     } else {
                        echo '<script>alert("Odered unsuccessful!");</script>';
                     }
                  }
                  ?>
                  <div class="row justify-content-center">
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>First Name</b></p>
                           <input type="text" name="first_name">
                        </div>
                     </div>
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>Last Name</b></p>
                           <input type="text" name="last_name">
                        </div>
                     </div>
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>Contact Number</b></p>
                           <input type="number" name="contact_number">
                        </div>
                     </div>
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>Address</b></p>
                           <input type="text" name="address">
                        </div>
                     </div>
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>Order</b></p>
                           <input type="text" name="order">
                        </div>
                     </div>
                     <div class=" col-12 col-md-5 col-lg-5 col-sm-10 mb-2">
                        <div class="input">
                           <p><b>Quantity</b></p>
                           <input type="number" name="quantity">
                        </div>
                     </div>
                  </div>
                  <input type="submit" name="customer_order" class="btn btn-warning mx-auto d-block">
               </form>
            </div>
         </div>
      </div>
   </section>

   <!--TEAM SECTION-->
   <section id="team" class="team section-padding">      <div class="container justify-content-center">
         <h1 class="text-center">Our <span class="text-warning font-title">Team</span></h1>

         <div class="row mt-5 justify-content-center">
         <?php
            $sql = "SELECT * FROM team";
            $query = mysqli_query($conn, $sql);
            if($query){
                 // <img src="uploads/"'.$team_img.' class="card-img-top rounded-circle">
               while($row = mysqli_fetch_assoc($query)){
                  $first_name = $row['first_name'];
                  $last_name = $row['last_name'];
                  $team_role = $row['team_role'];
                  $team_img = $row['team_img'];

                  echo '<div class="col-10 col-sm-10 col-md-5 col-lg-4">
                           <div class="card text-center px-3 mb-5 pt-3 mx-auto">
                              <div class="profile">
                              <img src="./admin/uploads/' . $team_img . '" class="card-img-top rounded-circle">
                              </div>
                              <div class="card-body text-center">
                                 <div class="team-info">
                                    <h2 class="card-title">'.$first_name.' '.$last_name.'</h2>
                                    <p><B>'.$team_role.'</B></p>
                                 </div>
                              </div>
                           </div>
                        </div>';
               }
            }
         ?>


         </div>
      </div>
   </section>

   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

