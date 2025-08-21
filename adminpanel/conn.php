<?php
   $conn = mysqli_connect("localhost","root","","adminpanel");
   if (!$conn) {
         die("connection failed:". mysqli_connect_error());
   }
?>