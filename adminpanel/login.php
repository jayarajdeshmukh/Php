<?php
 session_start();
 include("conn.php");

 if($_SERVER["REQUEST_METHOD"] == "POST")
 {
    echo $username=$_POST["username"];
  echo  $password=md5($_POST["password"]);
    $query="select*from adminuser where username='$username' AND password='$password'";
    $result=mysqli_query($conn,$query);


    

    if(mysqli_num_rows($result)== 1)
        {
            $_SESSION['admin']=$username;
            header("Location:dashboard.php");
           
 }
 else
 {
    $error = "Invalid Credentials";
 }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
</head>
<body>
    <h2>Login Page</h2>
    <form method="post">
        Username:<input type="text" name="username" required> <br><br>
        Password:<input type="password" name = "password" required> <br><br>
        <input type="submit" value="login">
        
    </form>
    <?php
      if(isset($error)) echo "<p style = 'color:red;'>$error </p>";
    ?>
</body>
</html>