<?php
session_start();
if (isset($_SESSION["id"])) {
   header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login Form</title>
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="style.css">
   <style>
      body{
         background-image: url('milktea.avif');
         background-size: cover;
         background-position: fixed; 
         background-repeat: no-repeat;
      }
   </style>
</head>

<body>

   <div class="container">
      <div class="row align-items-center justify-content-center vh-100 ">
         <div class="col-10 col-md-10 col-lg-6 col-md-6">
            <img src="./admin/logo.jpg" height="400" width="400" class="img-fluid rounded-circle mx-auto d-block">
         </div>
         <div class="col-10 col-md-10 col-lg-5 form-container"  style=" background-color: #f7f7f7bb;">
         <?php
            if (isset($_SESSION['success'])) {
               echo '<div class="alert alert-success p-1 mt-3">' . $_SESSION['success'] . '</div>';
               unset($_SESSION['success']);
            }
            if (isset($_SESSION['failed_email'])) {
               echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['failed_email'] . '</div>';
               unset($_SESSION['failed_email']);
            }
            if (isset($_SESSION['failed_password'])) {
               echo '<div class="alert alert-danger p-1 mt-3">' . $_SESSION['failed_password'] . '</div>';
               unset($_SESSION['failed_password']);
            }
            ?>
            <?php
               require_once('database.php');
               require_once('function.php');

               if(isset($_POST['submit'])){
                  $email = $_POST['email'];
                  $password = $_POST['password'];

                  $sql = "SELECT * FROM users WHERE email = '$email'";
                  $query = mysqli_query($conn, $sql);  
                  $num_rows = mysqli_num_rows($query); 
                  if($num_rows == 1){
                     $row = mysqli_fetch_assoc($query);
                     if(password_verify($password, $row['password'])){
                        $_SESSION['id'] = $row['id'];
                        $_SESSION['username'] = $row['username'];
                        header('Location: index.php');
                     }
                     else{
                        $_SESSION['failed_password'] = "Incorrect password!";
                        header('Location: login.php');                     }
                  }else{
                     $_SESSION['failed_email'] = "Email not registered!";
                     header('Location: login.php');
                  }
               }
            ?>
            <form action="login.php" method="post">
               <h1 class="text-center">Login</h1>
               <label><b>Email</b></label>
               <div class="form-group">
                  <input type="email" placeholder="Enter email" name="email" class="form-control" required>
               </div>
               <label><b>Password</b></label>
               <div class="form-group">
                  <input type="password" placeholder="Enter password" name="password" class="form-control" required>
               </div>
               <div class="form-btn">
                  <input type="submit" value="login" name="submit" class="btn btn-primary mx-auto d-block">
               </div>
            </form>

            <div>
               <p class="text-center mt-3">Not registered yet? <a href="signup.php">Signup here</a></p>
            </div>
         </div>
      </div>

   </div>
</body>

</html>
