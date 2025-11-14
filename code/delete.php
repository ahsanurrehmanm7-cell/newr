<?php 
include 'connect.php';
$id=$_GET['id'];


$sql="SELECT * FROM form WHERE id={$id}";
$result=mysqli_query($conn,$sql);
$row=mysqli_fetch_assoc($result);
// print_r($image);
// die();
if(file_exists($row['image'])){
    unlink($row['image']);
    $execute=mysqli_query($conn,"DELETE FROM form where id={$row['id']}");
    echo "Both image and record deleted";
}
else{
$execute=mysqli_query($conn,"DELETE FROM form where id={$row['id']}");
echo "Image Was not found but record Deleted";
}

    ?>