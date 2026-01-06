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
    <title>Rejestracja</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div id="main">
    <a href="login.php"><button type="submit" class="customButton">Przejdź na stronę logowania</button></a>
        <div id="container">
            
            <form action="" method="POST">
                
                <div class="label">Login</div>
                <input type="text" name="login" required>
                <div class="label">Hasło</div>
                <input type="password" name="password" required>
                <div class="label"></div>
                <input id="login" type="submit" value="Zarejestruj się" name="register">

            </form>
        </div>
        <?php
            if(isset($_POST['register']))
            {
                if(isset($_POST['login']) && isset($_POST['password']))
                {
                    $login=$_POST['login'];
                    $password=$_POST['password'];

                    $query="SELECT * FROM user where login='$login';";
                    $wynik=mysqli_query(conn(),$query);

                    if(mysqli_num_rows($wynik)>0)
                        echo "Nie mozna zarejestrowac, bo login jest juz zajety.";
                    else
                    {
                        $query="INSERT INTO `user` (`login`, `password`) VALUES ('$login', '$password');";
                        $wynik=mysqli_query(conn(),$query);
                        header("location: login.php");
                    }
                    while($row = mysqli_fetch_assoc($wynik))
                    {    
                        $login_db=$row['login'];
                        $password_db=$row['password'];
                        if (($login==$login_db)&&($password=$password_db))
                        {
                            $login="";
                            $password="";
                            
                        }
                                    
                    }
                }
            }
        ?>
    </div>
</body>
</html>