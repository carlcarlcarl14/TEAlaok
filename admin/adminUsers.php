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
   <title>User Panel</title>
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
            <h1 class="display-4 text-center text-warning font-title">User Panel</h1>
               <?php
               if (isset($_SESSION['success']) && $_SESSION['success'] != '') {
                  echo '<div class="alert alert-success p-1 mt-3">' . $_SESSION['success'] . '</div>';
                  unset($_SESSION['success']);
               }
               if (isset($_SESSION['failed']) && $_SESSION['failed'] != '') {
                  echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['failed'] . '</div>';
                  unset($_SESSION['failed']);
               }
               if (isset($_SESSION['email_exist']) && $_SESSION['email_exist'] != '') {
                  echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['email_exist'] . '</div>';
                  unset($_SESSION['email_exist']);
               }
               if (isset($_SESSION['password_not_match']) && $_SESSION['password_not_match'] != '') {
                  echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['password_not_match'] . '</div>';
                  unset($_SESSION['password_not_match']);
               }
               ?>
               <button class="btn btn-primary mt-3" type="button" data-bs-toggle="modal" data-bs-target="#modal">
                  Add new user
               </button>

               <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modal" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered">
                     <div class="modal-content">
                        <?php
                        if (isset($_POST['submit'])) {
                           $username = $_POST['username'];
                           $email = $_POST['email'];
                           $password = $_POST['password'];
                           $confirm_password = $_POST['cpassword'];

                           $sql_user = "SELECT * FROM users WHERE username = '$username'";
                           $user_query = mysqli_query($conn, $sql_user);
                           $user_num_rows = mysqli_num_rows($user_query);
                           if ($user_num_rows > 0) {
                              $_SESSION['failed'] = "Username is already exists!";
                              header('Location: adminUsers.php');

                           }
                           else{
                              $sql_email = "SELECT * FROM users WHERE email = '$email'";
                              $email_query = mysqli_query($conn, $sql_email);
                              $email_num_rows = mysqli_num_rows($email_query);
                              if ($email_num_rows > 0) {
                                 $_SESSION['email_exist'] = "Email is already exists!";
                                 header('Location: adminUsers.php');
                              }
                              else {
                                 if ($password !== $confirm_password) {
                                    $_SESSION['password_not_match'] = "Password does not match!";
                                    header('Location: adminUsers.php');
                                 } else {
                                    $hashed_password = hashPassword($password);
                                    $sql = "INSERT INTO users(username, email, password) VALUES ('$username','$email', '$hashed_password')";
                                    $query = mysqli_query($conn, $sql);
                                    if ($query) {
                                       $_SESSION['success'] = "Added successfully!";
                                       header('Location: adminUsers.php');
                                    } else {
                                       $_SESSION['failed'] = "Failed to add!";
                                       header('Location: adminUsers.php');
                                    }
                                 }
                              }
                           }


                        }
                        ?>
                        <div class="modal-header">
                           <h5 class="modal-title">User form</h5>
                           <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                           <form action="adminUsers.php" method="POST">

                              <div class="mb-1">
                                 <label class="form-label">Username</label>
                                 <input type="text" class="form-control" name="username">
                              </div>
                              <div class="mb-1">
                                 <label class="form-label">Email</label>
                                 <input type="email" class="form-control" name="email">
                              </div>
                              <div class="mb-1">
                                 <label class="form-label">Password</label>
                                 <input type="password" class="form-control" name="password">
                              </div>
                              <div class="mb-1">
                                 <label class="form-label">Confirm Password</label>
                                 <input type="password" class="form-control" name="cpassword">
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                 <button type="submit" class="btn btn-primary" name="submit">Submit</button>
                              </div>

                           </form>
                        </div>
                     </div>
                  </div>
               </div>
               <div class="table-responsive overflow-auto">
                  <table class="table table-hover table-bordered text-center">
                     <thead>
                        <tr class="table-warning table-active">
                           <th scope="col">ID</th>
                           <th scope="col">Username</th>
                           <th scope="col">Email</th>
                           <th scope="col">Password</th>
                           <th scope="col">Operations</th>
                        </tr>

                     </thead>
                     <?php
                     $sql = "SELECT * FROM users";
                     $query = mysqli_query($conn, $sql);
                     if ($query) {
                        while ($row = mysqli_fetch_assoc($query)) {
                           $id = $row['id'];
                           $full_name = $row['username'];
                           $email = $row['email'];
                           $password = $row['password'];

                           echo '<tr>
                                    <th scope="row">' . $id . '</th>
                                    <td>' . $full_name . '</td>
                                    <td>' . $email . '</td>
                                    <td>' . $password . '</td>
                                    <td>
                                       <button class="btn btn-primary" type="button"><a href="adminUpdateUser.php?updateid=' . $id . '" class="text-light text-decoration-none">Update</a></button>
                                       <button class="btn btn-danger"><a href="adminDeleteUser.php? deleteid=' . $id . '" class="text-light text-decoration-none">Delete</a></button>
                                    </td>
                                 </tr>';
                        }
                     }
                     ?>
               </div>
            </div>
            </table>
         </div>
      </div>
   </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</html>

