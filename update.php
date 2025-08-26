<?php

require_once "connect.php";
        //   $id = $_SESSION['id'];
          $query = "update users set name='$_POST[name]',email='$_POST[email]',mobile='$_POST[mobile]',address='$_POST[address]'";
          $result = mysqli_query($connection, $query);

?>
<script type="text/javascript">
    alert("Updated successfully...");
    window.location.herf = "user_dashboard.php";
</script>