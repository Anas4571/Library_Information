<?php
require_once "connect.php";
require('functions.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  </style>
  <link rel="stylesheet" href="style.css" />
</head>

<body>
  <nav class="navbar-expand-lg navbar-dark bg-black" style="display: flex;justify-content: space-between">
    <strong><a style="color: white;font-size: 25px; " class="navbar-brand" href="admin_dashboard.php">Library Management System</a></strong>
    <font style="color: white"><span><strong>Welcome: <?php echo $_SESSION['name']; ?></strong></span></font>
    <font style="color: white"><span><strong>Email: <?php echo $_SESSION['email']; ?></strong></span></font>
    <ul class="nav nav-bar navbar-right">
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
      <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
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
      </ul>
    </div>
  </nav>

  <spam>
    <marquee style="color:#ffffff" ;>Welcome to the digital library</marquee></span><br>

    <div class="row">
      <div class="col-md-4"></div>
      <div class="col-md-4">
      <form action="" method="post" id = "return_book">
          <div class="form-group" >
            <input type="hidden" name="student_id" value="<?php $_SESSION['id'];?>">
            <label>Book to Return</label>
            <select class="form-control" name="book_name">
              <option>-Select BOOK-</option>
              <?php
              $id = $_SESSION['id'];
              $query = "select book_name from issued_books where status = 0";
              $result = mysqli_query($connection, $query);
              while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value = '{$row['book_name']}' >{$row['book_name']}</option>";
              }
              ?>
            </select>
          </div><br>
          <button class="btn btn-primary" name="return" type="submit">Return</button>
        </form>
      </div>
    </div>
    <div class="col-md-4"></div>

    </div>
    <?php
    if (isset($_POST['return'])) {
      
      $book_name = $_POST['book_name'];
      $query = "UPDATE issued_books SET status = 1 WHERE book_name = '$book_name' AND student_id = '{$_SESSION['id']}' ";  
      if(mysqli_query($connection, $query)){
        echo "
            <script>
                alert('book returned');
            </script>
        ";
      }
    }
    ?>

    <div>
      <img style="z-index:-5;position:fixed;top:10px;bottom:10px;right:10px;left:0px; width:100%" ; src="library.jpg">
    </div> <br><br><br><br><br><br><br>
    <!-- <center><footer>&copy Anas Siddique</footer></center> -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
</body>

</html>