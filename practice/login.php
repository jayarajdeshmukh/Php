<?php
 
 include 'index.php';

 if(isset($_POST["submit"])){
   if(!empty($_POST['username'])&& !empty($_POST['password'])){
    $user=$_POST['username'];
    $pass=$_POST['password'];

    $sql="select *from loginpage where username='$user' and password='$pass'";
    $result=mysqli_query($conn,$sql);
    $nr=mysqli_num_rows($result);
    if($nr!=0){
        while($row=mysqli_fetch_array($result)){
            $du=$row['username'];
            $dp=$row['password'];
        }
        if($user==$du&& $pass==$dp){
            header("location:home.php");
        }

    }
    else{
        echo 'invalid username or password';
    } 
 }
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
    <div>
        <form method="post">
            <div>
                <label for="user">Username</label>
                <input type="text" name="username">
            </div>
            <div>
                <label for="pass">Password</label>
                <input type="password" name="password">
            </div>
            <button type="submit" name="submit"><a href="home.php"></a>Login</button>
        </form>
    </div>
</body>
</html>