<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    
    <?php   
        function conn()
        {
        $login = "localhost";
        $user = "root";
        $pass = "";
        $DB = "pszostak_zaginieni";

        $conn=mysqli_connect($login,$user,$pass,$DB);
        return $conn;
        }
    ?>
</body>
</html>