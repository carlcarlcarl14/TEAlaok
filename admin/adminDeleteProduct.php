<?php
   session_start();
   if (!isset($_SESSION["admin_id"])) {
      header("Location: adminLogin.php");
   }
   require_once('database.php');
   if(isset($_GET['deleteid'])){
      $id = $_GET['deleteid'];

      $sql = "DELETE FROM products WHERE product_id = '$id'";
      $query = mysqli_query($conn, $sql);
      if($query){
         $_SESSION['success'] = "Deleted successfully!";
         header('Location: adminProducts.php');
      }
      else{
         $_SESSION['failed'] = "Can't delete the record, please try again!";
         header('Location: adminProducts.php');
      }
   }
?>