<?php 
include 'connection4.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="index.php">home</a>
    <table border="1px" cellpadding="10px" cellspacing="0px">
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>phone</th>
            <th colspan="2">Action</th>
        </tr>
        <?php 
        $query="SELECT * FROM student1";
        $data=mysqli_query($con,$query);
        $res=mysqli_num_rows($data);

       if ($res) {
        while ($row = mysqli_fetch_assoc($data)) {
            echo "<tr>";
            echo "<td>" . $row['FirstName'] . "</td>";
            echo "<td>" . $row['LastName'] . "</td>";
            echo "<td>" . $row['phone'] . "</td>";
            echo "<td><a href='update.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm'>Edit</a></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No records found</td></tr>";
    }
        ?>
    </table>
</body>
</html>