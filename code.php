<?php
   include_once('database.php');
   if(isset($_POST['customer_order'])){
      $first_name = $_POST['first_name'];
      $last_name = $_POST['last_name'];
      $contact_number = $_POST['contact_number'];
      $address = $_POST['address'];
      $ordered_products = $_POST['ordered_products'];
      $quantity = $_POST['quantity'];

      $sql = "INSERT INTO orders (first_name, last_name, contact_number, address, order, quantity) VALUES('$first_name', '$last_name', '$contact_number', '$address', '$ordered_products', '$quantity')";
      $query = mysqli_query($conn, $sql);
      if($query){
        echo '<script>alert("Odered successfully!");</script>';
      }
      else {
         echo '<script>alert("Odered unsuccessful!");</script>';
      }
   }
?>