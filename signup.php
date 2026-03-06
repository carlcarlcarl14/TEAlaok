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
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
   <link rel="stylesheet" href="style.css">
   <title>Registration Form</title>
</head>
<body class="signup-page">
   <div class="row justify-content-center">

      <div class="col-5">
         <div class="container mt-5 p-5" style=" background-color: #f7f7f7bb;">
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
            <?php
            require_once('database.php');
            require_once('function.php');

            if (isset($_POST['submit'])) {
               $username = $_POST['username'];
               $email = $_POST['email'];
               $password = $_POST['password'];
               $confirm_password = $_POST['confirm_password'];

               $sql_user = "SELECT * FROM users WHERE username = '$username'";
               $user_query = mysqli_query($conn, $sql_user);
               $user_num_rows = mysqli_num_rows($user_query);
               if ($user_num_rows > 0) {
                  $_SESSION['failed'] = "Username is already exists!";
                  header('Location: signup.php');

               }
               else{
                  $sql_email = "SELECT * FROM users WHERE email = '$email'";
                  $email_query = mysqli_query($conn, $sql_email);
                  $email_num_rows = mysqli_num_rows($email_query);
                  if ($email_num_rows > 0) {
                     $_SESSION['failed'] = "Email is already exists!";
                     header('Location: signup.php');
                  }
                  else {
                     if ($password !== $confirm_password) {
                        $_SESSION['failed'] = "Password does not match!";
                        header('Location: signup.php');
                     } else {
                        $hashed_password = hashPassword($password);
                        $sql = "INSERT INTO users(username, email, password) VALUES ('$username','$email', '$hashed_password')";
                        $query = mysqli_query($conn, $sql);
                        if ($query) {
                           $_SESSION['success'] = "Added successfully!";
                           header('Location: signup.php');
                        } else {
                           $_SESSION['failed'] = "Failed to add!";
                           header('Location: signup.php');
                        }
                     }
                  }
               }


            }
            ?>
            <form action="signup.php" method="post">
               <h1 class="text-center">Signup Form</h1>
               <label><b>Username</b></label>
               <div class="form-group">
                  <input type="text" class="form-control" name="username" placeholder="Username" required>
               </div>
               <label><b>Email</b></label>
               <div class="form-group">
                  <input type="email" class="form-control" name="email" placeholder="Email" required>
               </div>
               <label><b>Password</b></label>
               <div class="form-group">
                  <input type="password" class="form-control" name="password" placeholder="Password" required>
               </div>
               <label><b>Confirm Password</b></label>
               <div class="form-group">
                  <input type="password" class="form-control" name="confirm_password" placeholder="Confirm Password" required>
               </div>
               <div class="form-btn">
                  <input type="submit" class="btn btn-primary mx-auto d-block" value="Register" name="submit">
               </div>
            </form>
            <div>
               <p class="text-center">Already registered? <a href="login.php">Login here</a></p>
            </div>
         </div>
      </div>

   </div>
</body>

</html>
