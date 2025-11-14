<?php
include 'connection4.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $fname=$_POST['firstname'];
    $lname=$_POST['lastname'];
    $phone=$_POST['phone'];

    $sql="INSERT INTO myupdate (firstname,lastname,phone) VALUES ('$fname', '$lname', '$phone')";
    $data=mysqli_query($con,$sql);

    if($data){
        echo "data inserted";
    }
    else{
        echo "data not inserted";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
 <form action="" method="post">
    <label for="firstname">First Name</label>
    <input type="text" name="firstname" id="firstname" required><br><br>

    <label for="lastname">Last Name</label>
    <input type="text" name="lastname" id="lastname" required><br><br>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone" required><br><br>

    <button type="submit" name="save_btn">Save</button>
    <button  type="submit" name="save_btn"><a href="view1.php">view</a></button>
</form>
</body>
</html>