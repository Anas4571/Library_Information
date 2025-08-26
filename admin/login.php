<?php

//  session_start();
if (isset($_POST['login'])) {
  require_once "connect.php";
  //   $connection=mysqli_connect($db_host, $db_user, $db_pass, $db_name);
  //   $db = mysqli_select_db($connection,"library managment");
  $query = "select * from admins where email = '$_POST[email]'";
  $query_run = mysqli_query($connection, $query);
  while ($row = mysqli_fetch_assoc($query_run)) {
    if ($row['email'] == $_POST['email']) {
      if ($row['password'] == $_POST['password']) {
        session_start();
        $_SESSION['id'] = $row['id'];
        $_SESSION['name'] = $row['name'];
        $_SESSION['email'] = $row['email'];
        header("Location:admin_dashboard.php");
        exit();
      } else {
?>
        <br><br>
        <center><span class="alert-danger">Wrong Password</span></center>
<?php
      }
    } else {
      echo "Wrong Email ID";
    }
  }
}
?>