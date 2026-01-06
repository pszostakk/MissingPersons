<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Osoba zaginiona</title>
    <link rel="stylesheet" href="person.css">
</head>
<body>
    <section id = "images">

    <a href="index.php"><button type="submit" class="customButton">Wróć do strony głównej</button></a>

    <?php
    $conn=mysqli_connect('localhost','root','','pszostak_zaginieni')
    or die('Błąd połączenia/bazy danych');
    
    $id_person = $_GET['id_person'];

    $qr1="select * from missing_person where id_person='$id_person'";
    $wn1=mysqli_query($conn, $qr1);

    echo "<div class='image'>";
    while($r=mysqli_fetch_assoc($wn1)){
        echo "<img src=img/".$r['img_path']."/".$r['img_name']." alt='".$r['img_name']."'>";
        $_SESSION['id_person']=$id_person;
        echo "<hr>";
        echo "<div class='desc'>";
        echo "<p> Imię: ".$r['name']."</p>";
        echo "<p> Nazwisko: ".$r['surname']."</p>";
        echo "<p> Rok Urodzenia: ".$r['birth_year']."</p>";
        echo "<p> Kontakt do osoby zgłaszającej zaginienie: ".$r['phone_number']."</p>";
        echo "<p> Data zgłoszenia osoby zaginionej: ".$r['date_add']."</p>";
        echo "</div>";
    }
    echo "</div>";

    ?>
    <section>
</body>
</html>