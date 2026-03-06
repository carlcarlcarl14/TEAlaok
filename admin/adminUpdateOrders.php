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
         <div class="bg-warning col-auto col-sm-3 col-md-3 col-lg-3 min-vh-100 justify-content-center overflow-hidden">
            <div class="bg-warning p-2 overflow-auto">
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

         <div class="col-5 mx-auto d-block mt-5">
            <div class="container bg-light" style="box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
               <div class="row">
                  <?php

                  if (isset($_GET['updateid'])) {
                     $id = $_GET['updateid'];

                     $sql = "SELECT * FROM orders WHERE order_id = '$id'";
                     $query = mysqli_query($conn, $sql);
                     $num_rows = mysqli_num_rows($query);

                     if (!$query) {
                        echo 'error';
                     } else {
                        $row = mysqli_fetch_assoc($query);
                     }
                  }
                  ?>


                  <?php
                  if (isset($_POST['update_order'])) {
                     if (isset($_GET['new_id'])) {
                        $new_id = $_GET['new_id'];
                     }

                     $first_name = $_POST['first_name'];
                     $last_name = $_POST['last_name'];
                     $contact_number = $_POST['contact_number'];
                     $address = $_POST['address'];
                     $ordered_products = $_POST['order'];
                     $quantity = $_POST['quantity'];


                     $sql = "UPDATE orders SET first_name = '$first_name', last_name ='$last_name', contact_number = '$contact_number', address = '$address', ordered_products = '$ordered_products', quantity = '$quantity' WHERE order_id = '$new_id'";
                     $query = mysqli_query($conn, $sql);
                     if (!$query) {
                        $_SESSION['failed'] = "Order not update, please try again.";
                        header('Location: adminOrders.php');
                     } else {
                        $_SESSION['success'] = "Order updated successfully";
                        header('Location: adminOrders.php');
                     }
                  }

                  ?>
                  <form action="adminUpdateOrders.php?new_id=<?php echo $id ?>" method="post" class="p-5">
                     <h1 class="text-center">Update Order Info</h1>

                     <label class="form-label"><b>First Name</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="first_name" value="<?php echo $row['first_name'] ?>" required>
                     </div>
                     <label class="form-label"><b>Last Name</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="last_name" value="<?php echo $row['last_name'] ?>" required>
                     </div>
                     <label class="form-label"><b>Contact Number</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="contact_number" value="<?php echo $row['contact_number'] ?>" required>
                     </div>
                     <label class="form-label"><b>Address</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="address" value="<?php echo $row['address'] ?>" required>
                     </div>
                     <label class="form-label"><b>Ordered Products</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="order" value="<?php echo $row['ordered_products'] ?>" required>
                     </div>
                     <label class="form-label"><b>Quantity</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="quantity" value="<?php echo $row['quantity'] ?>" required>
                     </div>


                     <div class="form-btn">
                        <input type="submit" class="btn btn-primary float-end" value="Update" name="update_order">
                        <button class="btn btn-secondary float-end"><a href="adminUsers.php" class="text-decoration-none text-light">Cancel</a></button>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>

</body>

</html>

