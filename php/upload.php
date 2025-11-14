<?php
include "connection.php";

if (isset($_POST['submit'])) {
    $file_name = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $folder = 'images/' . $file_name;

    // Insert into database
    $query = mysqli_query($con, "INSERT INTO images(file) VALUES('$file_name')");

    // Move file to folder
    if (move_uploaded_file($tempname, $folder)) {
        echo "<h2>File uploaded successfully</h2>";
    } else {
        echo "<h2>File not uploaded</h2>";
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
   <form method="post" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <br><br>
    <button type="submit" name="submit">Submit</button>
</form>

<div>
    <?php
    $res = mysqli_query($con, "SELECT * FROM images");
    while ($row = mysqli_fetch_assoc($res)) {
        echo '<img src="images/' . htmlspecialchars($row['file']) . '" alt="Image" width="200" style="margin:10px;" />';
    }
    ?>
</div>
</body>
</html>