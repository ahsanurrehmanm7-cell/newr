
<?php
$conn=new mysqli("localhost","root","","database1");
$sql="SELECT * FROM database1";
$result=mysqli_query($conn,$sql);
// print_r($result);
// print_r($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<table border="1">

 <tr>
    <th><td>FirstName</td></th>
    <th><td>LastName</td></th>
    <th><td>Gender</td></th>
</tr>
 <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . $row['FirstName'] . "</td>";
            echo "<td>" . $row['LastName'] . "</td>";
            echo "<td>" . $row['Gender'] . "</td>";
            echo "<td><a href='delete.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm'>Delete</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No records found</td></tr>";
    }

    mysqli_close($conn);
    ?>
</table>
</body>
</html>