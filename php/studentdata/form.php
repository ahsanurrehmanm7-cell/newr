<?php
include("connect1.php");
if ($_SERVER['REQUEST_METHOD']=="POST") {
    $fname = $_POST["fname"];
    $lname = $_POST["lname"];
    $age = $_POST["age"];

// $query ="insert into student";
 $sql = "INSERT INTO student (FirstName, LastName, Age) VALUES ('$fname', '$lname', '$age')";
$data = mysqli_query($conn,$sql);
   if ($data) {
        echo "Record inserted successfully";
    } else {
        echo "Record not inserted: " . mysqli_error($conn);
    }

    // Close the connection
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
    <form action="" method="post">
        <label for="first name">First name</label>
        <input type="text" name="fname" id="">
        <br><br>

          <label for="last name">last name</label>
        <input type="text" name="lname" id=""><br><br>

          <label for="Age">Age</label>
        <input type="number" name="age" id="">
        <br><br>
        <button type="submit">save</button>
    </form>
</body>
</html>