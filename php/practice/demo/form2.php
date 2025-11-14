<?php
include("connection2.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $fname  = $_POST["fname"];
    $lname  = $_POST["lname"];
    $gender = $_POST["gender"];

    // --- Handle Image Upload ---
    $image = $_FILES["image"]["name"];  // Get image file name
    $tmp_name = $_FILES["image"]["tmp_name"]; // Temp file path

    // Move uploaded file to "uploads" folder
    move_uploaded_file($tmp_name, "uploads/" . $image);

    // --- Insert into database ---
    $sql = "INSERT INTO database1 (FirstName, LastName, Gender, image)
            VALUES ('$fname', '$lname', '$gender', '$image')";

    $data = mysqli_query($conn, $sql);

    if ($data) {
        echo "Record inserted successfully";
    } else {
        echo "Record not inserted: " . mysqli_error($conn);
    }

    mysqli_close($conn);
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
    <form action="" method="post" enctype="multipart/form-data>
        <label for="first name">First name</label>
        <input type="text" name="fname" id="">
        <br><br>

          <label for="last name">last name</label>
        <input type="text" name="lname" id=""><br><br>

          <label for="gender">gender</label>
        <input type="text" name="gender" id="">

        <label for="image">Image</label>
        <input type="file" name="image">
        <br><br>
        <button type="submit">save</button>
        <button type="delete">delete</button>
    </form>
</body>
</html>