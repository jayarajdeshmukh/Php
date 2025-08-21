<?php
include("conn.php");
session_start();

if(!isset($_SESSION['admin'])){
   header('Location:login.php');
   exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Welcome <?php  echo $_SESSION['admin']; ?> </h1>
    <ul>
        <li><a href="services.php">Total Services</a></li>
        <li><a href="contacts.php">Recieved Contact List</a></li>
        <li><a href="products.php">Total Products</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>