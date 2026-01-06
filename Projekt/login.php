<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("connect.php");
conn();
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logowanie</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div id="main">
    <a href="register.php"><button type="submit" class="customButton">Stwórz konto</button></a>
      <div id="container">
        <form action="" method="POST">

         <div class="label">Login</div>
         <input type="text" name="login">
         <div class="label">Hasło</div>
         <input type="password" name="password">
         <div class="label"></div>
         <input type="submit" value="Zaloguj się" id="login">
   
         </form>
      </div>

      <?php
      $login = " ";
      $password = " ";
      
      if(isset($_POST['login']) && isset($_POST['password']))
      {
         $login=$_POST['login'];
         $password=$_POST['password'];
      }
        
      echo "</br>";
        
        
      $query="SELECT * FROM user;";
      $wynik=mysqli_query(conn(),$query);

      while($row = mysqli_fetch_assoc($wynik))
         {  
            $id_user_db=$row['id_user'];
            $login_db=$row['login'];
            $password_db=$row['password'];
            if (($login==$login_db)&&($password==$password_db))
            {
               $_SESSION['user'] = 1;
               $_SESSION['id_user'] = $id_user_db;
               header("location: index.php");
            }
         }
        ?>
   </div>
</body>
</html>
<?php
mysqli_close(conn());
?>