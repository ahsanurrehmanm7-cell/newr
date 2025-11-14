<?php
include 'connection5.php';

if($_SERVER['REQUEST_METHOD']=="POST"){
    $fname=$_POST['firstname'];
    $rollnumber=$_POST['rollnumber'];
    $phone=$_POST['phone'];

    $sql="INSERT INTO class (firstname,rollnumber,phone) VALUES ('$fname', '$rollnumber', '$phone')";
    $data=mysqli_query($con,$sql);

    if($data){
       ?>
<script type="text/javascript">
    alert("data inserted successfully");
     </script>
       <?php
    }
    else{
       ?>
       <script type="text/javascript">
alert("please try again");
       </script>
       <?php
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
    <label for="firstname">First name</label>
    <input type="text" name="firstname" id="firstname" required><br><br>

    <label for="rollnumber"> rollnumber</label>
    <input type="text" name="rollnumber" id="rollnumber" required><br><br>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone" required><br><br>

    <button type="submit" name="save_btn">Save</button>
    <button  type="submit" name="save_btn"><a href="display.php">view</a></button>
</form>
</body>
</html>