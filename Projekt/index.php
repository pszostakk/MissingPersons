<?php
 session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osoby Zaginione</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
    <div id="header">
        <p>Osoby zaginione</p>
    </div id="header">
    <div id="content-bar">
        <a href="missing_person_form.php"><button type="submit" class="customButton">Dodaj zaginioną osobę</button></a>
        <a href="login.php" class="logoutButton"><button type="submit" class="customButton">Wyloguj się</button></a>
    </div>
    <hr>
    <?php
        /*wyświetlenie zdjęć z bazy */
    $conn=mysqli_connect('localhost','root','','pszostak_zaginieni')
    or die('Błąd połączenia/bazy danych');
    $qr1="select * from missing_person;";
    $wn1=mysqli_query($conn,$qr1);
    echo "<div class='image'>";
    while($r=mysqli_fetch_array($wn1)){
        echo "<div class='image-container'>";
        echo "<a href='person.php?id_person=".$r[0]."'>";
        echo "<img src=img/".$r['img_path']."/".$r['img_name']." alt='".$r['img_name']."'>";
        echo "</a>";
        echo "<p>".$r['name']." ".$r['surname']."</p>";
        echo "</div>";
    }
    echo "</div>";
    mysqli_close($conn);
?>
</body>
</html>