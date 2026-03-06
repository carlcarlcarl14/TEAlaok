<?php
require_once('database.php');
session_start();
if (isset($_SESSION["admin_id"])) {
   header("Location: adminDashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="style.css">
   <title>Admin</title>
</head>
<style>
   body {
      background-color: #f8f9fa;
   }

   .login-container {
      margin-top: 100px;
   }
</style>

<body>

   </head>

   <body>
      <div class="container">
         <?php
         if (isset($_POST['submit'])) {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $sql = "SELECT * FROM admins WHERE username = '$username'";
            $query = mysqli_query($conn, $sql);
            $num_rows = mysqli_num_rows($query);
            if ($num_rows == 1) {
               $row = mysqli_fetch_assoc($query);
               if ($password == $row['password']) {
                  $_SESSION['admin_id'] = $row['admin_id'];
                  $_SESSION['admin_username'] = $row['admin_username'];
                  header('Location: adminDashboard.php');
               } else {
                  $_SESSION['failed'] = "Incorrect password!";
               }
            } else {
               $_SESSION['failed'] = "Invalid email!";
            }
         }
         ?>
         <div class="row justify-content-center login-container">
            <div class="col-4">
               <div class="card" style="box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                  <div class="card-header" style="background-image: linear-gradient(to right, vioet, blue, violet);">
                     <h3 class="text-center">Admin Login</h3>
                  </div>
                  <div class="card-body">
                     <form action="adminLogin.php" method="POST">
                        <div class="form-group">
                           <?php
                           if (isset($_SESSION['failed'])) {
                              echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['failed'] . '</div>';
                              unset($_SESSION['failed']);
                           }

                           ?>
                           <labe class="mt-3">Username</labe>
                           <input type="text" class="form-control" placeholder="Enter Username" name="username" required>
                        </div>
                        <div class="form-group">
                           <label for="inputPassword" class="mt-3">Password</label>
                           <input type="password" class="form-control" placeholder="Password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block mx-auto d-block mt-2" name="submit">Login</button>
                     </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </body>

</html>

</body>

</html>
