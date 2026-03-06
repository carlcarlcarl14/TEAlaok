<?php
session_start();
if (!isset($_SESSION["admin_id"])) {
   header("Location: adminLogin.php");
}
require_once('database.php');
if (isset($_GET['deleteid'])) {
   $id = $_GET['deleteid'];
   $sql = "DELETE FROM admins WHERE admin_id = '$id'";
   $query = mysqli_query($conn, $sql);
   if ($query) {
      $_SESSION['success'] = "Record deleted successfully.";

      header('location: adminAdmins.php');
   } else {
      $_SESSION['failed'] = "Record not deleted! Please try again.";
      header('location: adminAdmins.php');

   }
}
?>