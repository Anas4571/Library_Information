<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous"> >
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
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
  <nav class="navbar-expand-lg navbar-dark bg-black" style="display: flex;justify-content: space-between">
    <!-- <div class = "container-fluid"></div> -->
    <!-- <div class = "navbar-header">
      <a style = "color: white"; class = "navbar-brand" href ="index.php">Library Management System</a>
      <ul class = "nav nav-bar navbar-right">
        <li class = "nav-item">
          <a class = "nav-link" herf = "index.php">Admin Login</a>
        </li>
        <li class = "nav-item">
          <a class = "nav-link" herf = "index.php">User Login</a>
        </li>
        <li class = "nav-item">
          <a class = "nav-link" herf = "signup.php">Register</a>
        </li>    
      </ul>
    </div> -->

    <ul>
      <a style="color: white;font-size:25px;" class="navbar-brand" href="index.php">Library Management System</a>
    </ul>
    <ul class="nav nav-bar navbar-right">
      <li class="nav-item">
      <li><a class="nav-link" href="index.php">Admin Login</a></li>
      <li><a class="nav-link" href="../index.php">User Login</a></li>
      <li><a class="nav-link" href="../signup.php">Register</a></li>
    </ul>
  </nav><br>
  <spam>
    <marquee style="color:#ffffff" ;>Welcome to the digital library</marquee></span><br>
    <div class="row">
      <div class="col-md-4" id="side_bar_1">
        <h5>What we provide?</h5>
        <ul>
          <li>Free Wi-fi</li>
          <li>Peacefull Environment</li>
          <li>Discussion Room</li>
          <li>News Papers</li>
        </ul>
        <h5>Library Timing</h5>
        <ul>
          <li>Opening Timing: 8:00 AM</li>
          <li>Closing Timing: 8:00 PM</li>
          <li>Sunday Closed</li>
        </ul>
      </div>
      <div class="col-md-8" id="main_content_1">
        <center>
          <h3>Admin Login Form<h3>
        </center>
        <form action="login.php" method="post">
          <!-- <div class="form-group"> -->
          <!-- <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" placeholder="Enter email">
                <small id="emailHelp" class="form-text text-muted">We'll never share your email with anyone else.</small>
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Password</label>
    <input type="password" class="form-control" id="exampleInputPassword1" placeholder="Password">
  </div>
  <div class="form-check">
    <input type="checkbox" class="form-check-input" id="exampleCheck1">
    <label class="form-check-label" for="exampleCheck1">Check me out</label>
  </div>
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
        </form>     -->

          <!-- <label for = "name">Full Name:</label>
        <input type = "text" name = "name" class = "form-control" required> -->
          <div class="form-group">
            <label for="name">Email ID:</label>
            <input type="text" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label for="name">Password:</label>
            <input type="password" name="password" class="form-control" required>
            <!-- <div class="form-group">
            <label for = "name">Mobile Number:</label>
            <input type = "text" name = "mobile" class = "form-control" required>
            <div class="form-group">
              <label for = "name">Address:</label>
              <textarea rows="3" col = "40"class = "form-control" name = "address"></textarea>
            </div><br> -->
          </div>
          <br>
          <button type="submit" name="login" class="btn btn-primary">Login</button>
        </form>
        <?php
        //  session_start();
        //  if(isset($_POST['login'])){
        //   $connection=mysqli_connect($db_host, $db_user, $db_pass, $db_name);
        //   $db = mysqli_select_db($connection,"library managment");
        //   $query = "select * from users where email = '$_Post[email]'";
        //   $query_run = mysqli_query($connection, $query);
        //   while($row = mysqli_fetch_assoc($query_run)){
        //     if($row['email'] == $_Post['email']){
        //       if($row['password'] == $_Post['password']){
        //         session_start();
        //         $_SESSION['name'] = $row['name'];
        //         $_SESSION['email'] = $row['email'];
        //         header("Location:user_dashboard.php");
        //       }
        //       else{
        //       p
        //       }
        //     }
        //     else{
        //       echo"Wrong Email ID";
        //     }
        //   }
        //  }
        // 
        ?>
        <div>
          <img style="z-index:-5;position:fixed;top:10px;bottom:10px;right:10px;left:0px; width:100%" ; src="library.jpg">
        </div> <br><br><br><br><br><br><br>
        <center>
          <footer>&copy Anas Siddique</footer>
        </center>
</body>

</html>