<?php include 'connection5.php' ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="insert data.php">home</a>
    <table border="1" cellpadding=10px cellspacing=0px>
        <tr>
            <th>First Name</th>
            <th>Roll Number</th>
            <th>phone</th>
            <th colspan="2">Action</th>
        </tr>
    <?php 
    $sql="SELECT * FROM class";
    $data=mysqli_query($con,$sql);
      if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
    <td>{$row['firstname']}</td>
    <td>{$row['rollnumber']}</td>
    <td>{$row['phone']}</td>
    <td>
        <a href='update2.php?id={$row['id']}'>Edit</a>
       
    </td>
    <td> <a href='del.php?id={$row['id']}'>Delete</a></td>
</tr>";

            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
    
    ?>
    </table>
</body>
</html>