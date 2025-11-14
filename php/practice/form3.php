<?php 
include("connection3.php");
if($_SERVER['REQUEST_METHOD']=="POST"){
$cls = $_POST['class'];
$roll = $_POST['rollnumber'];
$ph = $_POST['phone'];

$sql = "INSERT INTO student (class,RollNumber,phone) VALUES('$cls','$roll','$ph')";
$res = mysqli_query($con,$sql);

if($res)
{
  echo "data inserted successfully";
}
else{
  echo "data not inserted";
}

 mysqli_close($con);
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
        <label for="class">class</label> 
        <input type="text" name="class"><br><br>

          <label for="RollNumber">RollNumber</label> 
        <input type="text" name="rollnumber"><br><br>

          <label for="phone">phone</label> 
        <input type="number" name="phone"><br><br>
        <button type="submit" name="submit">submit</button>
    </form>
</body>
</html>