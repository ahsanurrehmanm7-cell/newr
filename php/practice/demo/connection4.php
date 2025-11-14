<?php 
$con=new mysqli("localhost","root","","database4");

if($con){
     echo "connected successfully";
}
else{
    echo "not connected";
}
?>
