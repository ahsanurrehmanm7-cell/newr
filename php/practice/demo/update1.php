<?php
include 'connection4.php';
$id=$_GET['id'];
 $sql="SELECT * FROM myupdate WHERE id='$id'";
$data=mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($data);
?>

<form action="" method="post">
    <label for="firstname">First Name</label>
    <input value="<?php echo $row['firstname']; ?>" type="text" name="firstname" id="firstname" required><br><br>

    <label for="lastname">Last Name</label>
    <input value="<?php echo $row['lastname']; ?>" type="text" name="lastname" id="lastname" required><br><br>

    <label for="phone">Phone</label>
    <input value="<?php echo $row['phone']; ?>" type="text" name="phone" id="phone" required><br><br>

     <button type="submit" name="save_btn">Save</button>
    
    <a href="view1.php">View</a>
</form>

<?php
// if ($_SERVER["REQUEST_METHOD"] == "POST")
if (isset($_POST['save_btn']))
    // your code here
{
    $fname=$_POST['firstname'];
    $lname=$_POST['lastname'];
    $phone=$_POST['phone'];

    $update = "UPDATE myupdate SET firstname='$fname', lastname='$lname', phone='$phone' WHERE id='$id'";

    $res=mysqli_query($con,$update);
    // $row=mysqli_fetch_assoc($res);
    if($res){
    echo "data updated successfully";
    }
else{
    echo "data not updated";
}
}


?>