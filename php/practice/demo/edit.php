<?php
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "myDB";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($con->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "UPDATE MyGuests SET lastname='Doe' WHERE id=2";

if ($conn->query($sql) === TRUE) {
  echo "Record updated successfully";
} else {
  echo "Error updating record: " . $conn->error;
}

$conn->close();
?>

<Form>
 <form action="?id=<?php echo $_GET['id'];?>" method="post">
    <label for="firstname">First Name</label>
    <input value="<?php echo $row['firstname']?>" type="text" name="firstname" id="firstname" required><br><br>

    <label for="lastname">Last Name</label>
    <input value="<?php echo $row['firstname']?>" type="text" name="lastname" id="lastname" required><br><br>

    <label for="phone">Phone</label>
    <input value="<?php echo $row['firstname']?>" type="text" name="phone" id="phone" required><br><br>

    <button type="submit" name="save_btn">Save</button>
    <button  type="submit" name="save_btn"><a href="update.php">update</a></button>
</form>  