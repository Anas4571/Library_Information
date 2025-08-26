<?php
//  $connection = mysqli_connect("localhost","root","");
//  $db = mysqli_select_db($connection,"Library Managment");
//  $query = "insert into users values(null,'$_POST[name]','$_POST[email]','$_POST[password]',$_POST[mobile],'$_POST[address]')";
require "connect.php";
//  $db = mysqli_select_db($connection,"library managment");
 $query = "insert into users (name,email,password,mobile,address) values('$_POST[name]','$_POST[email]','$_POST[password]',$_POST[mobile],'$_POST[address]')";
 $query_run = mysqli_query($connection, $query);
 if(!$connection){
    die("failed!");
 }
?>
<script type = "text/javascript">
    alert("Registration successfully done......you may login now")
    window.location.href = "index.php";
</script>    
