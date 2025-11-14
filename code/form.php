  <div class="container mt-5 bg-info">
    <h2 class="mb-4 text-center">User Profile Form</h2>
    <!-- <form class="row g-3" action="connect.php" method="post"> -->
      <form method="POST" enctype="multipart/form-data" action="submit.php">

      <div class="col-md-6">
        <label for="Name" class="form-label">Name</label>
        <input type="text" class="form-control" name="name" id="name" placeholder="Enter name">
      </div>

      <div class="col-md-6">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control" name="email" id="email" placeholder="@gmail.com">
      </div>

      <div class="col-md-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" name="password" id="password">
      </div>

      <div class="col-md-3">
        <label for="address" class="form-label">Address</label>
        <input type="text" class="form-control" name="address" id="adress" placeholder="House, Street Number">
      </div>
      <div class="col-md-3">
        <label for="country" class="form-label">Country</label>
        <select class="form-select" name="country" id="country">
          <option value="pakistan">Pakistan</option>
          <option value="india">India</option>
          <option value="bangladesh">Bangladesh</option>
        </select>
      </div>

     


      <div class="col-md-6">
        <label class="form-label">Gender</label>
        <div>
          <input type="radio" class="form-check-input" name="gender" value="male" id="male">
          <label for="male" class="form-check-label">Male</label>
          <input type="radio" class="form-check-input ms-3" name="gender" value="female" id="female">
          <label for="female" class="form-check-label">Female</label>
        
        </div>
      </div>

      <div class="col-md-6">
        <label class="form-label">Hobbies</label>
        <div>
          <input type="checkbox" class="form-check-input" name="hobby" id="reading" value="reading">
          <label for="reading" class="form-check-label">Reading</label>
          <input type="checkbox" class="form-check-input ms-3" name="hobby" id="gaming" value="gaming">
          <label for="gaming" class="form-check-label">Gaming</label>
        </div>
      </div>

       <div class="col-md-6">
        <label for="website" class="form-label">Website</label>
        <input type="url" class="form-control" name="website" id="website" placeholder="https://example.com">
      </div>

      <div class="col-md-12">
        <label for="bio" class="form-label">Other Information</label>
        <textarea id="bio" class="form-control" name="bio" rows="3"></textarea>
      </div>

      <div class="mb-3">
  <label for="image" class="form-label">Upload Image</label>
  <input type="file" name="image" class="form-control">
</div>


      <div class="col-12">
        <input type="submit">
      </div>

    </form>
  </div>