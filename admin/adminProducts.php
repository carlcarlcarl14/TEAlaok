<?php
require_once('database.php');

session_start();

if (!isset($_SESSION["admin_id"])) {
   header("Location: adminLogin.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Products Panel</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="admin.css">
</head>

<body>
   <div class="container-fluid">
      <div class="row">
         <div class="bg-warning col-auto col-sm-3 col-md-3 col-lg-3 min-vh-100 justify-content-center">
            <div class="bg-warning p-2">
               <img src="logo.jpg" width="55" height="55" class="rounded-circle mx-auto d-block mt-4">
               <ul class="nav nav-pills flex-column mt-4 d-flex justify-content-center">
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminDashboard.php" class="nav-link text-white">
                        <i class="d-inline fa fa-gauge"></i><span class=" ms-3 d-none d-md-inline">Dashboard</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminAdmins.php" class="nav-link text-white">
                        <i class="d-inline fa fa-user-tie"></i><span class="d-inline ms-3 d-none d-md-inline">Admins</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminUsers.php" class="nav-link text-white">
                        <i class="d-inline fa fa-users"></i><span class="d-inline ms-3 d-none d-md-inline">Users</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminProducts.php" class="nav-link text-white">
                        <i class="d-inline fa fa-table-list"></i><span class="d-inline ms-3 d-none d-md-inline">Products</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminOrders.php" class="nav-link text-white">
                        <i class="d-inline fa fa-clipboard"></i><span class="d-inline ms-3 d-none d-md-inline">Orders</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminTeam.php" class="nav-link text-white">
                        <i class="d-inline fa fa-user"></i><span class="d-inline ms-3 d-none d-md-inline">Team</span>
                     </a>
                  </li>
                  <li class="nav-item py-2 py-sm-0 text-center mb-3">
                     <a href="adminLogout.php" class="nav-link text-white" id="logout-button">
                        <i class="d-inline fa fa-right-from-bracket"></i><span class="d-inline ms-3 d-none d-md-inline">Logout</span>
                     </a>
                  </li>
               </ul>
            </div>
         </div>

         <div class="col-8 col-sm-9 col-md-9 col-lg-9 mx-auto mt-5">
            <div class="container">
            <h1 class="display-4 text-center text-warning font-title">Product Panel</h1>
               <?php
               if (isset($_SESSION['success'])) {
                  echo '<div class="alert alert-success p-1 mt-3">' . $_SESSION['success'] . '</div>';
                  unset($_SESSION['success']);
               }
               if (isset($_SESSION['failed'])) {
                  echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['failed'] . '</div>';
                  unset($_SESSION['failed']);
               }

               ?>
               <button class="btn btn-primary mt-3" type="button" data-bs-toggle="modal" data-bs-target="#modal">
                  Add new product
               </button>

               <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content">
                        <?php

                        if (isset($_POST['add_product'])) {
                           $product_name = $_POST['product_name'];
                           $product_description = $_POST['product_description'];
                           $product_price = $_POST['product_price'];
                           $product_img = $_FILES["product_img"]['name'];


                           if (file_exists("upload/" . $product_img)) {
                              $_SESSION['failed'] = "Image already exists!";
                              header('Location: adminProducts.php');
                           } else {
                              $sql = "INSERT INTO products (product_name, product_description, product_price, product_img) VALUES('$product_name','$product_description','$product_price','$product_img')";
                              $query = mysqli_query($conn, $sql);

                              if ($query) {
                                 move_uploaded_file($_FILES["product_img"]["tmp_name"], "upload/" . $product_img);
                                 $_SESSION['success'] = "Product added successfully!";
                                 header('Location: adminProducts.php');

                              } else {
                                 $_SESSION['failed'] = "Product not added!";
                                 header('Location: adminProducts.php');
                              }
                           }
                        }
                        ?>
                        <div class="modal-header">
                           <h5 class="modal-title">Product form</h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           <form action="adminProducts.php" method="POST" enctype="multipart/form-data">

                              <div class="mb-1">
                                 <input type="text" class="form-control" name="product_name" placeholder="Product Name" required>
                              </div>
                              <div class="mb-1">
                                 <input type="text" class="form-control" name="product_description" placeholder="Description" required>
                              </div>
                              <div class="mb-1">
                                 <input type="number" class="form-control" name="product_price" placeholder="Price" required>
                              </div>
                              <div class="mb-1">
                                 <input type="file" class="form-control-file" name="product_img" required>
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                 <button type="submit" class="btn btn-primary" name="add_product">Add product</button>
                              </div>

                           </form>
                        </div>
                     </div>
                  </div>
               </div>

               <div class="table-responsive">
                  <table class="table table-hover table-bordered text-center">
                     <thead>
                        <tr class="table-warning table-active">
                           <th scope="col">Product_id</th>
                           <th scope="col">Product</th>
                           <th scope="col">Description</th>
                           <th scope="col">Price</th>
                           <th scope="col">Image</th>
                           <th scope="col">Operations</th>
                        </tr>
                     </thead>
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


                           echo '<tr>
                                    <th scope="row">' . $product_id . '</th>
                                    <td>' . $product_name . '</td>
                                    <td>' . $product_description . '</td>
                                    <td>' . $product_price . '</td>
                                    <td> <img src="upload/' . $product_img . '" width="50px" height="50px"></td>
                                    <td>
                                       <button class="btn btn-primary" type="button"><a href="adminUpdateProduct.php?updateid=' . $product_id . '" class="text-light text-decoration-none">Update</a></button>
                                       <button class="btn btn-danger"><a href="adminDeleteProduct.php? deleteid=' . $product_id . '" class="text-light text-decoration-none">Delete</a></button>
                                    </td>
                                 </tr>';
                        }
                     }
                     ?>
                     </>
               </div>
            </div>
            </table>
         </div>
      </div>
   </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</html>

