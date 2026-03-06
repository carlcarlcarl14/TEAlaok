<?php
require_once('database.php');
require_once('function.php');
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
   <link rel="stylesheet" href: adminUsers.css">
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

                     $sql = "SELECT * FROM users WHERE id = '$id'";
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
                  if (isset($_POST['update'])) {
                     if (isset($_GET['new_id'])) {
                        $new_id = $_GET['new_id'];
                     }
                     $email = $_POST['email'];
                     $username = $_POST['username'];
                     $password = $_POST['password'];
                     $cpassword = $_POST['cpassword'];

                     $sql_select = "SELECT * FROM users WHERE id = '$new_id'";
                     $result = mysqli_query($conn, $sql_select);
                     $row = mysqli_fetch_assoc($result);
                     $current_username = $row['username'];
                     $current_email = $row['email'];

                     $sql_user = "SELECT * FROM users WHERE username = '$username'";
                     $user_query = mysqli_query($conn, $sql_user);
                     $user_num_rows = mysqli_num_rows($user_query);
                     if ($user_num_rows > 0 && $username !== $current_username) {
                        $_SESSION['failed'] = "Username is already exists!";
                        header('Location: adminUsers.php');
                     } else {
                        $sql_email = "SELECT * FROM users WHERE email = '$email'";
                        $email_query = mysqli_query($conn, $sql_email);
                        $email_num_rows = mysqli_num_rows($email_query);
                        if ($email_num_rows > 0 && $email !== $current_email) {
                           $_SESSION['email_exist'] = "Email is already exists!";
                           header('Location: admdinUsers.php');
                        } else {
                           if ($password !== $cpassword) {
                              $_SESSION['password_not_match'] = "Password does not match!";
                              header('Location: adminUsers.php');
                           } else {
                              $hashed_password = hashPassword($password);
                              $sql = "UPDATE users SET  email ='$email',username = '$username', password = '$hashed_password' WHERE id = '$new_id'";
                              $query = mysqli_query($conn, $sql);
                              if (!$query) {
                                 $_SESSION['failed'] = "Operation failed, please try again.";
                              } else {
                                 $_SESSION['success'] = "User updated successfully!";
                                 header('Location: adminUsers.php');
                              }
                           }
                        }
                     }
                  }

                  ?>
                  <form action="adminUpdateUser.php?new_id=<?php echo $id ?>" method="post" class="p-5">
                     <h1 class="text-center">Update User Info</h1>
                     <label class="form-label"><b>Name</b></label>
                     <div class="form-group">
                        <input type="text" class="form-control" name="username" value="<?php echo $row['username'] ?>" required>
                     </div>
                     <label class="form-label"><b>Email</b></label>
                     <div class="form-group">
                        <input type="email" class="form-control" name="email" value="<?php echo $row['email'] ?>" required>
                     </div>
                     <label class="form-label"><b>Password</b></label>
                     <div class="form-group">
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
                     </div>
                     <label class="form-label"><b>Confirm Password</b></label>
                     <div class="form-group">
                        <input type="password" class="form-control" name="cpassword" placeholder="Confirm Password" required>
                     </div>
                     <div class="form-btn">
                        <input type="submit" class="btn btn-primary float-end" value="Update" name="update">
                        <button class="btn btn-secondary float-end"><a href="adminUsers.php" class="text-decoration-none text-light">Cancel</a></button>
                     </div>
                  </form>
               </div>
            </div>



         </div>

      </div>
   </div>

</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</html>

