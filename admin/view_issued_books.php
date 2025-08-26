<?php
require_once "connect.php";
require('functions.php');
session_start();

require_once "connect.php";
$id = $_SESSION['id'];
$query = "select issued_books.book_name, issued_books.book_author,issued_books.book_no, users.name from issued_books left join users on issued_books.student_id = users.id";
$result = mysqli_query($connection, $query);
// while($row = mysqli_fetch_assoc($result)){
//   $name = $row['name'];
//   $email = $row['email'];
//   $mobile = $row['mobile'];
//   $address = $row['address'];
//   $password = $row['password'];

// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous"> >
  <!-- <style type = "text/css">
      #side_bar{
        background-color:whitesmoke;
        padding:50px;
        width:300px;
        height:450px;
      } -->
  <style>
    /* body {
        background-image: url("library.jpg");
         } */
  </style>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <!-- <nav class = "navbar-expand-lg navbar-dark bg-black">
        <div class = "container-fluid"></div>
        <ul>
        <strong><a style = "color: white"; class = "navbar-brand" href ="index.php">Library Management System</a></strong>
        <font style = "color: white"><span><strong>Welcome: 
          <?php
          // echo $_SESSION['name'];
          ?>
        </strong></span></font>
        <font style = "color: white"><span><strong>Email:
           <?php
            //  echo $_SESSION['email'];
            ?>
          </strong></span></font>
      <ul class = "nav nav-bar navbar-right">
        <li class = "nav-item dropdown"> -->
  <!-- <a class = "nav-link dropdown-toggle" data-toggle = "dropdown">My Profile</a> -->
  <!-- <div class = "dropdown-menu"> -->
  <!-- <a class = "nav-link" href = "view_profile.php">View Profile</a>
            <a class = "nav-link" href = "edit_profile.php">Edit Profile</a>
            <a class = "nav-link" href = "change_password.php">Change Password</a> -->
  <!-- </div> -->
  <!-- <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              My Profile
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <a class="dropdown-item" href="#">View Profile</a>
          <a class="dropdown-item" href="#">Edit Profile</a>
          <a class="dropdown-item" href="#">Something else here</a>
        </div>
      </div> -->
  <!-- </li>
    <li class = "nav-item"><a class = "nav-link" href="logout.php">Logout</a></li> 
  </ul>    
</nav><br> -->
  <nav class="navbar-expand-lg navbar-dark bg-black" style="display: flex;justify-content: space-between">
    <!-- <div class = "container-fluid"></div> -->
    <strong><a style="color: white;font-size: 25px; " class="navbar-brand" href="admin_dashboard.php">Library Management System</a></strong>
    <font style="color: white"><span><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></span></font>
    <font style="color: white"><span><strong>Email: <?php echo $_SESSION['email']; ?></strong></span></font>
    <ul class="nav nav-bar navbar-right">
      <!-- <li class = "nav-item dropdown"> -->
      <!-- <a class = "nav-link dropdown-toggle" data-toggle = "dropdown">My Profile</a>
          <div class = "dropdown-menu"> -->
      <!-- <a class = "dropdown-item" href = "view_profile.php">View Profile</a>
            <a class = "dropdown-item" href = "edit_profile.php">Edit Profile</a>
            <a class = "dropdown-item" href = "change_password.php">Change Password</a>
          </div> -->
      <!-- <li class = "nav-item">  <a class = "nav-link" href = "view_profile.php">View Profile</a>
          <li class = "nav-item">  <a class = "nav-link" href = "edit_profile.php">Edit Profile</a>
          <li class = "nav-item">  <a class = "nav-link" href = "change_password.php">Change Password</a> -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
          My Profile
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="view_profile.php">View Profile</a></li>
          <li><a class="dropdown-item" href="edit_profile.php">Edit Profile</a></li>
          <!-- <li><hr class="dropdown-divider"></li> -->
          <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
        </ul>
      </li>
      <!-- <div class="dropdown">
            <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              My Profile
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
          <a class="dropdown-item" href="#">View Profile</a>
          <a class="dropdown-item" href="#">Edit Profile</a>
          <a class="dropdown-item" href="#">Something else here</a>
        </div>
      </div> -->
      <!-- </li> -->
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
    </ul>
  </nav>
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd">
    <div>
      <ul class="nav navbar-nav navbar-center">
        <li class="nav-item">
          <a herf="admin_dashboard.php" class="nav-link">Dashboard</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Book
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="">Add New Books</a></li>
            <li><a class="dropdown-item" href="">Manage Books</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Category
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="">Add New Category</a></li>
            <li><a class="dropdown-item" href="">Manage Category</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Authors
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="">Add New Author</a></li>
            <li><a class="dropdown-item" href="">Manage Author</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a href="admin_dashboard.php" class="nav-link">Issue Book</a>
        </li>
      </ul>
    </div>
  </nav>

  <spam>
    <marquee style="color:#ffffff" ;>Welcome to the digital library</marquee></span><br>

    <!-- <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-8">
            <form>
                <tabel class="tabel-bordered" width="900px" style="text-algin:center">
                <tr>
                    <th>Name:</th>
                    <th>Email:</th>
                    <th>Mobile:</th>
                    <th>Address:</th>
                </tr>
        <?php

        //  $result = mysqli_query($connection, $query);
        //  if($row = mysqli_fetch_assoc($result)){
        //  $name = $row['name'];
        //  $email = $row['email'];
        //  $mobile = $row['mobile'];
        //  $address = $row['address'];
        //  }
        ?>
             
            </tabel>
            </form>
        </div>
        <div class="col-md-2"></div>
    </div> -->
    <div id="cat_table">
      <table class="table table-striped">
        <div class="table responsive">
          <thead>
            <tr>
              <!-- <th>id</th>            -->
              <th>Name</th>
              <th>Author</th>
              <th>Number</th>
              <th>Student Name</th>
            </tr>
          </thead>
          <tbody>
            <?php



            if (mysqli_num_rows($result) > 0) {
              // output data of each row
              while ($row = mysqli_fetch_assoc($result)) {


                echo '<tr>
                   
                  <td>' . $row["book_name"] . '</td>
                  <td>' . $row["book_author"] . '</td>
                  <td>' . $row["book_no"] . '</td>
                  <td>' . $row["name"] . '</td>
                </tr>';
              }
            } else {
              echo "0 results";
            }
            ?>
          </tbody>
        </div>
      </table>
    </div>

    <div>
      <img style="z-index:-5;position:fixed;top:10px;bottom:10px;right:10px;left:0px; width:100%" ; src="library.jpg">
    </div> <br><br><br><br><br><br><br>
    <!-- <center><footer>&copy Anas Siddique</footer></center> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>