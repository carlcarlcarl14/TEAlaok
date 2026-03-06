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
   <title>Orders Panel</title>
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
            <h1 class="display-4 text-center text-warning font-title">Order Panel</h1>
               <?php
               if (isset($_SESSION['success']) && $_SESSION['success'] != '') {
                  echo '<div class="alert alert-success p-1 mt-3">' . $_SESSION['success'] . '</div>';
                  unset($_SESSION['success']);
               }
               ?>
               <button class="btn btn-primary mt-3" type="button" data-bs-toggle="modal" data-bs-target="#modal">
                  Add new order
               </button>

               <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content">
                        <?php

                        if (isset($_POST['add_order'])) {
                           $first_name = $_POST['first_name'];
                           $last_name = $_POST['last_name'];
                           $contact_number = $_POST['contact_number'];
                           $address = $_POST['address'];
                           $ordered_products = $_POST['ordered_products'];
                           $quantity = $_POST['quantity'];

                           $sql = "INSERT INTO orders (first_name, last_name, contact_number, address, ordered_products, quantity) VALUES('$first_name', '$last_name', '$contact_number', '$address', '$ordered_products', '$quantity')";
                           $query = mysqli_query($conn, $sql);

                           if ($query) {
                              $_SESSION['success'] = "Order added successfully!";
                              header('Location: adminOrders.php');
                           } else {
                              $_SESSION['failed'] = "Order not added!";
                              header('Location: adminOrders.php');
                           }
                        }
                        ?>
                        <div class="modal-header">
                           <h5 class="modal-title">Order Form</h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           <form action="adminOrders.php" method="POST" enctype="multipart/form-data">

                              <div class="mb-1">
                                 <input type="text" class="form-control" name="first_name" placeholder="First name" required>
                              </div>
                              <div class="mb-1">
                                 <input type="text" class="form-control" name="last_name" placeholder="Last name" required>
                              </div>
                              <div class="mb-1">
                                 <input type="number" class="form-control" name="contact_number" placeholder="Contact number" required>
                              </div>
                              <div class="mb-1">
                                 <input type="text" class="form-control" name="address" placeholder="Address" required>
                              </div>
                              <div class="mb-1">
                                 <input type="text" class="form-control" name="ordered_products" placeholder="Order product" required>
                              </div>
                              <div class="mb-1">
                                 <input type="number" class="form-control" name="quantity" placeholder="Quantity" required>
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                 <button type="submit" class="btn btn-primary" name="add_order">Add order</button>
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
                           <th scope="col">Order_id</th>
                           <th scope="col">First Name</th>
                           <th scope="col">Last name</th>
                           <th scope="col">Contact Number</th>
                           <th scope="col">Address</th>
                           <th scope="col">Ordered Products</th>
                           <th scope="col">Quantity</th>
                           <th scope="col"> Operations</th>

                        </tr>

                     </thead>
                     <?php
                     require_once('database.php');
                     $sql = "SELECT * FROM orders";
                     $query = mysqli_query($conn, $sql);
                     if ($query) {
                        while ($row = mysqli_fetch_assoc($query)) {
                           $order_id = $row['order_id'];
                           $first_name = $row['first_name'];
                           $last_name = $row['last_name'];
                           $contact_number = $row['contact_number'];
                           $address = $row['address'];
                           $ordered_products = $row['ordered_products'];
                           $quantity = $row['quantity'];

                           echo '<tr>
                                    <th scope="row">' . $order_id . '</th>
                                    <td>' . $first_name . '</td>
                                    <td>' . $last_name . '</td>
                                    <td>' . $contact_number . '</td>
                                    <td>' . $address . '</td>
                                    <td>' . $ordered_products . '</td>
                                    <td>' . $quantity . '</td>


                                    <td>
                                       <button class="btn btn-primary" type="button"><a href=adminUpdateOrders.php?updateid=' . $order_id . '" class="text-light text-decoration-none">Update</a></button>
                                       <button class="btn btn-danger"><a href="adminDeleteOrders.php? deleteid=' . $order_id . '" class="text-light text-decoration-none">Delete</a></button>
                                    </td>
                                 </tr>';
                        }
                     }
                     ?>
               </div>
            </div>
         </div>
      </div>
   </div>
   </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</html>

