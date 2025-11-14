<?php
// $conn = new mysqli("localhost", "root", "", "form");

// if ($conn->connect_error) {
//     die("Connection failed: " . $conn->connect_error);
// }

// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     $Name = $_POST['name'];
//     $Email = $_POST['email'];
//     $Password = password_hash($_POST['password'], PASSWORD_DEFAULT);
//     $Address = $_POST['address'];
//     $Country = $_POST['country'];
//     $Gender = $_POST['gender'];
//     $Hobby =$_POST['hobby'];
//     $Website = $_POST['website'];
//     $Bio = $_POST['bio'];

//         //image upload
//     $uploadDir = "uploads/";
//     $imageName = basename($_FILES["image"]["name"]);
//     $image = $uploadDir . $imageName;

//     // Move uploaded file
//     if (move_uploaded_file($_FILES["image"]["tmp_name"], $image)) {
//         // File uploaded successfully
//     } else {
//         $image = "uploads/default.png"; // optional fallback if upload fails
//     }

//     // Insert query
//     $sql = $conn->prepare("INSERT INTO form (name, email, password, address, country, gender, hobby, website, bio,image)
//                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?,?)");
//     $sql->bind_param("ssssssssss", $Name, $Email, $Password, $Address, $Country, $Gender, $Hobby, $Website, $Bio,$image);
//     $sql->execute();
//     $sql->close();
// }
// $result = $conn->query("SELECT * FROM form");
// // Pagination setup
// $limit = 1; // records per page
// $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
// $offset = ($page - 1) * $limit;

// // Get total record count
// $total_sql = "SELECT COUNT(*) AS total FROM form";
// $total_result = $conn->query($total_sql);
// $total_row = $total_result->fetch_assoc();
// $total_records = $total_row['total'];
// $total_pages = ceil($total_records / $limit);

// // Fetch limited records
// $result = $conn->query("SELECT * FROM form LIMIT $limit OFFSET $offset");

?>
<?php include 'connect.php'?>
<?php include 'fetchAll.php'?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>All Form Records</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4">
    <h3 class="text-center mb-4 text-success">All Form Submissions</h3>
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Address</th>
          <th>Country</th>
          <th>Gender</th>
          <th>Hobbies</th>
          <th>Website</th>
          <th>Bio</th>
          <th>Image</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['address']}</td>
                        <td>{$row['country']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['hobby']}</td>
                        <td><a>{$row['website']}</a></td>
                        <td>{$row['bio']}</td>
                        <td><img src='{$row['image']}' width='50' height='50' style='border-radius:50%; object-fit:cover;'></td>
                       
                        <td><a href='delete.php?id={$row['id']}'>Delete</a></td>
                        <td><a href='edit.php?id={$row['id']}'>Edit</a></td>
                        </tr>";
            }
        } else {
            echo "<tr><td colspan='9' class='text-center text-muted'>No records found</td></tr>";
        }
        ?>
      </tbody>
    </table>
    <div class="d-flex justify-content-center mt-4">
  <nav>
    <ul class="pagination">
      <!-- Previous Button -->
      <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?php $page - 1 ?>">Previous</a>
      </li>

      <!-- Numbered Pages -->
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
          <a class="page-link" href="?page=<?= $i ?>">   <?= $i ?>   </a>
          <a href="google.com">google</a>
        </li>
      <?php endfor; ?>

      <!-- Next Button -->
      <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
      </li>
    </ul>
  </nav>
</div>


    <div class="text-center mt-3">
      <a href="index.php" class="btn btn-primary">Go Back</a>
      <a href="edit.php" class="btn btn-primary">edit</a>
    </div>
  </div>
</div>

</body>
</html>
<?php
$conn->close();
?>
