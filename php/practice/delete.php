<?php
// Create connection
include("connection4.php");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$id=$_GET['id'];
// sql to delete a record
$sql = "DELETE FROM myupdate WHERE id={$id}";
$data=mysqli_query($con,$sql);
if($data){
// if ($conn->query($sql) === TRUE) {
  echo "Record deleted successfully";
} else {
  echo "Error deleting record: " . $conn->error;
}

$conn->close();
?>