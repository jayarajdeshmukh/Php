<?php
include("conn.php");
session_start();
if (!isset($_SESSION['admin'])) {

    header("Location:login.php");
    exit();
}
$result = mysqli_query($conn,"select * from services");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Services List</h1>

    <table border="1">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) {  ?>
            <tr>
                <td><?=$row['id']  ?></td>
                <td><?=$row['title']  ?></td>
               <td><?=$row['description']  ?></td>
            </tr>
    
            <?php } ?>
    </table>
</body>
</html>