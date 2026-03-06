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
   <title>Dashboard</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="admin.css">
</head>

<body>
   <div class="container-fluid">
      <div class="row">
         <div class="bg-warning col-auto col-sm-3 col-md-3 col-lg-3 min-vh-100 justify-content-center">
            <div class="bg-warning p-2">
               <img src="logo.jpg" height="55" width="55" class=" rounded-circle mx-auto d-block mt-4">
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
            <div class="row justify-content-center gy-3">
               <h1 class="display-4 text-center text-warning font-title">Dashboard</h1>
               <?php
               $sql = "SELECT * FROM users";
               $query = mysqli_query($conn, $sql);
               $num_rows = mysqli_num_rows($query);
               ?>
               <div class="col-10 col-sm-10 col-md-5 col-lg-4">
                  <div class="card">
                     <div class="card-body">
                        <h1><?php echo $num_rows; ?><i class="fa fa-users float-end mt-4 text-warning"></i></h1>
                        <p>Users</p>
                     </div>
                  </div>
               </div>

               <?php
               $sql = "SELECT * FROM orders";
               $query = mysqli_query($conn, $sql);
               $num_rows = mysqli_num_rows($query);
               ?>
               <div class="col-10 col-sm-10 col-md-5 col-lg-4">
                  <div class="card">
                     <div class="card-body">
                        <h1><?php echo $num_rows; ?><i class="fa fa-clipboard float-end mt-4 text-warning"></i></h1>
                        <p>Orders</p>
                     </div>
                  </div>
               </div>
               <?php
               $sql = "SELECT * FROM products";
               $query = mysqli_query($conn, $sql);
               $num_rows = mysqli_num_rows($query);
               ?>
               <div class="col-10 col-sm-10 col-md-5 col-lg-4">
                  <div class="card" style="background-image: linear-gradient(to right, gold, rgb(255, 153, 0), gold);">
                     <div class="card-body">
                        <h1><?php echo $num_rows; ?><i class="fa fa-table-list float-end mt-4 text-dark"></i></h1>
                        <p>Products</p>
                     </div>
                  </div>
               </div>

               <?php
               $sql = "SELECT * FROM admins";
               $query = mysqli_query($conn, $sql);
               $num_rows = mysqli_num_rows($query);
               ?>
               <div class="col-10 col-sm-10 col-md-5 col-lg-4">
                  <div class="card">
                     <div class="card-body">
                        <h1><?php echo $num_rows; ?><i class="fa fa-user-tie float-end mt-4 text-warning"></i></h1>
                        <p>Admin</p>
                     </div>
                  </div>
               </div>

               <?php
               $sql = "SELECT * FROM team";
               $query = mysqli_query($conn, $sql);
               $num_rows = mysqli_num_rows($query);
               ?>
               <div class="col-10 col-sm-10 col-md-5 col-lg-4">
                  <div class="card">
                     <div class="card-body">
                        <h1><?php echo $num_rows; ?><i class="fa fa-clipboard float-end mt-4 text-warning"></i></h1>
                        <p>Orders</p>
                     </div>
                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>

</body>

</html>

