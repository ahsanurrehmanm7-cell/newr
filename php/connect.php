<?php

$conn=new mysqli("localhost","root","","database");

if($conn){
    echo "connected successfully";
}
else{
    echo "not connected";
}
$sql = "INSERT INTO users (name, email,phone)
VALUES ('John', 'john@example.com', '0300')";
if ($conn->query($sql) === TRUE) {
  echo "New record created successfully";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

?>