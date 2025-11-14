<?php include 'connection4.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <a href="index.php">home</a>
    <table border=1px cellpadding=10px cellspacing=0px>
        <tr>
            <th>Firstname</th>
            <th>lastname</th>
            <th>phone</th>
            <th>image</th>
            <th colspan="2">Action</th>
        </tr>
        <?php
        $sql = "SELECT * FROM myupdate";
        $data = mysqli_query($con, $sql);

        if (mysqli_num_rows($data) > 0) {
            while ($row = mysqli_fetch_assoc($data)) {
                echo "<tr>
                <td>{$row['firstname']}</td>
                <td>{$row['lastname']}</td>
                <td>{$row['phone']}</td>
              
                <td>
               
                </td>
               
        <td>
         <a href='update1.php?id={$row['id']}'>Edit</a>
        <a href='delete.php?id={$row['id']}'>Delete</a>
        </td>

              </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }



        ?>
    </table>
</body>

</html>