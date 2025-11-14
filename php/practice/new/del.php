<?php
include 'connection5.php';
$id=$_GET['id'];
$query="SELECT * FROM class WHERE id='$id'";
$exc=mysqli_query($con,$query);
$row=mysqli_fetch_assoc($exc);
if($row){

    $del="DELETE FROM class WHERE id='$id'";
    $data=mysqli_query($con,$del);

   if($data){
       ?>
<script type="text/javascript">
    alert("data deleted successfully");
    window.open("http://localhost/php/practice/new/display.php","_self");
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
