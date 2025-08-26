<?php 
 session_start();
 require_once "connect.php";
 function get_user_issue_book_count(){
          // $id = $_SESSION['id'];
          global $connection;
          $user_issue_book_count=0;
          $query = "select count(*) as user_issue_book_count from issued_books where student_id = $_SESSION[id] and status = 0 ";
          $result = mysqli_query($connection, $query);
          while($row = mysqli_fetch_assoc($result)){
          $get_user_issue_book_count = $row['user_issue_book_count'];
        }
        return($get_user_issue_book_count);
      }
      

function get_user_return_book_count(){
  global $connection;
          // $id = $_SESSION['id'];
          $user_issue_book_count=0;
          $query = "select count(*) as user_return_book_count from issued_books where student_id = $_SESSION[id] and status = 0 ";
          $result = mysqli_query($connection, $query);
          while($row = mysqli_fetch_assoc($result)){
          $get_user_return_book_count = $row['user_return_book_count'];
        }
        return($get_user_return_book_count);
      }
      ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous"> >
      <link rel = "stylesheet" href = "style.css"/> 
    </head>
    <body>
<nav class = "navbar-expand-lg navbar-dark bg-black" style ="display: flex;justify-content: space-between">
        <!-- <div class = "container-fluid"></div> -->
        <strong><a style = "color: white;font-size: 25px; " class = "navbar-brand" href ="user_dashboard.php">Library Management System</a></strong>
        <font style = "color: white"><span><strong>Welcome: <?php echo $_SESSION['name'];?></strong></span></font>
        <font style = "color: white"><span><strong>Email: <?php echo $_SESSION['email'];?></strong></span></font>
        <ul class = "nav nav-bar navbar-right" >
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
    <li class = "nav-item"><a class = "nav-link" href="logout.php">Logout</a></li> 
  </ul>    
</nav>
<nav class="navbar navbar-expand-lg navbar-light" style="background-color: #e3f2fd">
    <div>
      <ul class="nav navbar-nav navbar-center">
        <li class="nav-item">
          <a herf="user_dashboard.php" class="nav-link">Dashboard</a>
        </li>
    <a href="view_book.php"><button type="button" class="btn btn-light" style="background-color: #e3f2fd" href="view_book.php">View Books</button></a>
    <li class="nav-item">
          <a href="issue_book.php" class="nav-link">Issue Book</a>
        </li>
  </nav>
<spam><marquee style = "color:#ffffff";>Welcome to the digital library</marquee></span><br>
  <div class = "row">
    <div class = "col-md-3"></div>
    <div class="card bg-light" style="width:300px">
        <div class="card-header">Issued Books:</div>
        <div class="card-body">
          <p class="card-text">Total number of issued books:<?php echo get_user_issue_book_count(); ?></p>
          <a href="view_issued_book.php" class="btn btn-success" target="_blank">View Issued Books</a>
        </div>
        </div>

        <div id="return_book1" class="card bg-light" style="width:300px">
        <div class="card-header">Return Book:</div>
        <div class="card-body">
          <p class="card-text">Books to return:<?php echo get_user_return_book_count(); ?></p>
          <a href="return_book.php" class="btn btn-danger" target="_blank">View Return Book</a>
        </div>
        </div>
    <div class = "col-md-3"></div>
    <div class = "col-md-3"></div>
    <div class = "col-md-3"></div>
  </div>
  
          <div> 
           <img style = "z-index:-5;position:fixed;top:10px;bottom:10px;right:10px;left:0px; width:100%"; src = "library.jpg">
           </div> <br><br><br><br><br><br><br>
          <center><footer>&copy Anas Siddique</footer></center>
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
        </body>
        </html> 