<?php
session_start();
require_once "connect.php";
        //   $id = $_SESSION['id'];
        $password = "";
          $query = "select * from users where email='$_SESSION[email]'";
          $result = mysqli_query($connection, $query);
          while($row = mysqli_fetch_assoc($result)){
            $password = $row['password'];
          }
          if($password == $_POST['old_password']){
            $query = "update users set password = '$_POST[new_password]' where email = '$_SESSION[email]'";
          }

?>
<script type="text/javascript">
    alert("Password updated successfully...");
    window.location.herf = "user_dashboard.php";
</script>