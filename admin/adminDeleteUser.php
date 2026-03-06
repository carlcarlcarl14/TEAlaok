<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
   header("Location: adminLogin.php");
}
require_once('database.php');
if (isset($_GET['deleteid'])) {
   $id = $_GET['deleteid'];

   $sql = "DELETE FROM users WHERE id = '$id'";
   $query = mysqli_query($conn, $sql);
   if ($query) {
      $_SESSION['success'] = "Deleted successfully!";
      header('location: adminUsers.php');
   } else {
      die(mysqli_error($conn));
   }
}
?>
