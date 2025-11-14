<?php
include "connection4.php";
$id=$_GET['id'];
$sql="SELECT * FROM myupdate WHERE id={$id}";
$result=mysqli_query($con,$sql);
$row=mysqli_fetch_assoc($result);
if($row){
    $sql="DELETE FROM myupdate WHERE id={$id}";
    $execute=mysqli_query($con,$sql);
    echo "Deleted Succesfully";
}
else{
    echo "Record Not found";
}
print_r($row);


?>