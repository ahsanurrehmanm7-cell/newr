<?php
include 'connection5.php';
$id=$_GET['id'];
 $sql="SELECT * FROM class WHERE id='$id'";
$data=mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($data);
?>

<form action="" method="post">
    <label for="firstname">First Name</label>
    <input value="<?php echo $row['firstname']; ?>" type="text" name="firstname" id="firstname" required><br><br>

    <label for="rollnumber">Roll number</label>
    <input value="<?php echo $row['rollnumber']; ?>" type="text" name="rollnumber" id="rollnumber" required><br><br>

    <label for="phone">Phone</label>
    <input value="<?php echo $row['phone']; ?>" type="text" name="phone" id="phone" required><br><br>

     <button type="submit" name="save_btn">Save</button>
    
    <a href="display.php">View</a>
</form>

<?php
// if ($_SERVER["REQUEST_METHOD"] == "POST")
if (isset($_POST['save_btn']))
    // your code here
{
    $fname=$_POST['firstname'];
    $rollnumber=$_POST['rollnumber'];
    $phone=$_POST['phone'];

    $update = "UPDATE class SET firstname='$fname', rollnumber='$rollnumber', phone='$phone' WHERE id='$id'";

    $res=mysqli_query($con,$update);
    // $row=mysqli_fetch_assoc($res);
   if($data){
       ?>
<script type="text/javascript">
    alert("data updated successfully");
     </script>
       <?php
    }
    else{
       ?>
       <script type="text/javascript">
alert("please try again");
       </script>
       <?php
    }
}


?>