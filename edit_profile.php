<?php
session_start();
require_once "connect.php";
$id = $_SESSION['id'];
$query = "SELECT * FROM users WHERE id = '" . $id . "'";
$result = mysqli_query($connection, $query);
if ($row = mysqli_fetch_assoc($result)) {
  $name = $row['name'];
  $email = $row['email'];
  $mobile = $row['mobile'];
  $address = $row['address'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous"> >
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <nav class="navbar-expand-lg navbar-dark bg-black" style="display: flex;justify-content: space-between">
    <strong><a style="color: white;font-size: 25px; " ; class="navbar-brand" href="index.php">Library Management System</a></strong>
    <font style="color: grey"><span><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></span></font>
    <font style="color: grey"><span><strong>Email: <?php echo $_SESSION['email']; ?></strong></span></font>
    <ul class="nav nav-bar navbar-right">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          My Profile
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="view_profile.php">View Profile</a></li>
          <li><a class="dropdown-item" href="edit_profile.php">Edit Profile</a></li>
          <li><a class="dropdown-item" href="change_password">Change Password</a></li>
        </ul>
      </li>
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </nav><br>
  <spam>
    <marquee style="color:#ffffff" ;>Welcome to the digital library</marquee></span><br>
    <div class="row">
      <div class="col-md-4"></div>
      <div class="col-md-4">
        <form id="view_profile" action="update.php" method="post">
          <div class="form-group">
            <label style="color:black">Name:</label>
            <input type="text" class="form-control" value="<?php echo $name; ?>" name="name">
          </div>
          <div class="form-group">
            <label style="color:black">Email:</label>
            <input type="text" class="form-control" value="<?php echo $email; ?>" name="email">
          </div>
          <div class="form-group">
            <label style="color:black">Mobile:</label>
            <input type="text" class="form-control" value="<?php echo $mobile; ?>" name="mobile">
          </div>
          <div class="form-group">
            <label style="color:black">Address:</label>
            <textarea row="3" cols="40" name="address" class="form-control"><?php echo $address; ?></textarea><br>
          </div>
          <button class="btn btn-primary" type="submit">Update</button>
        </form>
      </div>
      <div class="col-md-4"></div>
    </div>

    <div>
      <img style="z-index:-5;position:fixed;top:10px;bottom:10px;right:10px;left:0px; width:100%" ; src="library.jpg">
    </div> <br><br><br><br><br><br><br>
    <center>
      <footer>&copy Anas Siddique</footer>
    </center>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>