<?php 
 
          //  session_start();
         if(isset($_POST['login'])){
            require_once "connect.php";
        //   $connection=mysqli_connect($db_host, $db_user, $db_pass, $db_name);
        //   $db = mysqli_select_db($connection,"library managment");
          $query = "select * from users where email = '$_POST[email]'";
          $query_run = mysqli_query($connection, $query);
          if(mysqli_num_rows($query_run) > 0 ){
            while($row = mysqli_fetch_assoc($query_run)){
              if($row['email'] == $_POST['email']){
                if($row['password'] == $_POST['password']){
                  session_start();
                  $_SESSION['id'] = $row['id'];
                  $_SESSION['name'] = $row['name'];
                  $_SESSION['email'] = $row['email'];
                  header("Location:user_dashboard.php");
                  exit();
                }
                else{
                  header("Location:index.php?wrong_password");
                  exit();
                }
              }
              else{
                header("Location: index.php?no_user");
                exit();
              }
            }

          }else{
            header("Location: index.php?no_user");
            exit();
          }
          
         }
