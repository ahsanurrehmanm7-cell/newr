
<?php 
$con = new mysqli("localhost","root","","ahsan");

if($con){
    echo "database connected";
}
else{
    echo "database not connected";
}
?>