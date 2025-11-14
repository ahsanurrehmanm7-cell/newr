<?php include 'connect.php'; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Name     = $_POST['name'];
    $Email    = $_POST['email'];
    $Password     = $_POST['password'];
    $Address  = $_POST['address'];
    $Country  = $_POST['country'];
    $Gender   = $_POST['gender'];
    $Hobby  = $_POST['hobby'];
    $Website  = $_POST['website'];
    $Bio      = $_POST['bio'];
    $Image      = $_FILES['image'];

    // Validation
    if (empty($Name) || empty($Email) || empty($Password) || empty($Address) ||
        empty($Country) || empty($Gender) || empty($Hobby) ||
        empty($Website) || empty($Bio) || empty($Image)) {
        die("<h4 style='color:red;'>Please fill all fields.</h4>");
    }
}

       $passwordHash = password_hash($Password, PASSWORD_DEFAULT);


        // Image upload
        $uploadDir = "uploads/";
        $imageName = basename($_FILES["image"]["name"]);
        $image = $uploadDir . $imageName;

        if (!move_uploaded_file($_FILES["image"]["tmp_name"], $image)) {
            $image = "uploads/default.png"; // fallback if upload fails
        }

        // Insert into database
        $sql = $conn->prepare("INSERT INTO form (name, email, password, address, country, gender, hobby, website, bio, image)
                               VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $sql->bind_param("ssssssssss", $Name, $Email, $Password, $Address, $Country, $Gender, $Hobby, $Website, $Bio, $image);

        if ($sql->execute()) {
            echo "<h4 style='color:green;'>Record entered successfully!</h4>";
        } else {
            echo "<h4 style='color:red;'>Error while saving record.</h4>";
        }

        $sql->close();
?>