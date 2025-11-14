 <?php
include 'connection4.php';

// Get student data by ID
$id = $_GET['id'];
$query = "SELECT * FROM student1 WHERE id = $id";
$result = mysqli_query($con, $query);
$row = mysqli_fetch_assoc($result);
// Update data on form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $fname = $_POST['firstname'];
    $lname = $_POST['lastname'];
    $phone = $_POST['phone'];

    $update = "UPDATE student1 SET firstname = '$fname', lastname = '$lname', phone = '$phone' WHERE id = $id";
    if (mysqli_query($con, $update)) {
        echo "Data updated successfully.";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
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

