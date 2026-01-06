<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj zaginioną osobę</title>
    <link rel="stylesheet" href="form.css">
</head>
    <a href="index.php"><button type="submit" class="customButton">Wróć do strony głównej</button></a>
<div class="input-wrapper">
    <h1>Dodaj osobę zaginioną</h1>
    <form enctype="multipart/form-data" action="" method="post" id="uploadForm">
        <label for="name">Imię osoby zaginionej</label><br/>
        <input type="text" name="name" id="name" placeholder="Imię osoby zaginionej" required/><br/>
        <label for="surname">Nazwisko osoby zaginionej</label><br/>
        <input type="text" name="surname" id="surname" placeholder="Nazwisko osoby zaginionej" required/><br/>
        <label for="year">Rok urodzenia osoby zaginionej</label><br/>
        <input type="number" min="1930" max="2025" step="1" name="year" id="year" required/><br/>
        <label for="phoneNumber">Podaj swój numer telefonu</label><br/>
        <input type="text" name="phoneNumber" id="phoneNumber" required><br>
        <label for="obrazek">Dodaj zdjęcie zaginionej osoby</label><br>
        <input type="file" name="obrazek" required/><br>
        <input type="submit" value="Wyślij" name="upload" id="upload">
    </form>
    </div>
<?php
        /*upload */
        /*tworzenie folderu */
        $dzis=date("Y-m-d");
        if(!is_dir("img")){
            mkdir("img",0777);
        }
        if(!is_dir("img/$dzis")){
        mkdir("img/$dzis",0755);
        }else{

        }
        /*upload zdjecia */
        if(isset($_POST['upload']))
            {
        if(isset($_FILES["obrazek"]["type"]) && ($_FILES["obrazek"]["size"])){
            $sourcePath = $_FILES['obrazek']['tmp_name'];
            $file = $_FILES['obrazek']['name'];
            $targetPath = "./img/$dzis/".$file;
        if(move_uploaded_file($sourcePath,$targetPath)){
            echo "Plik: ".$file." został poprawnie przesłany.";
        }else{
            echo "Nie udało się przesłać pliku do bazy";
        }
        }else{
        echo "Nie dodałeś pliku";
        }
        /*dodanie zdjęcia do bazy danych */
        $conn=mysqli_connect('localhost','root','','pszostak_zaginieni')
        or die('Błąd połączenia/bazy danych');
        $date_add = date("Y-m-d H:i:s");
        $name = $_POST['name'];
        $surname = $_POST['surname'];
        $birthYear = $_POST['year'];
        $phoneNumber = $_POST['phoneNumber'];
        $id_user=$_SESSION['id_user'];
        $addimage="INSERT INTO missing_person(img_path,img_name,date_add,name,surname,birth_year,phone_number,id_user) VALUES('$dzis','$file','$date_add','$name','$surname','$birthYear','$phoneNumber','$id_user');";
        if (mysqli_query($conn, $addimage)) {
            echo "Dodano osobę do bazy danych.";
          } else {
            echo "Error: " . $addimage . "<br>" . mysqli_error($conn);
        }
    }
    ?>
</body>
</html>