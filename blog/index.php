<?php
include("connectbd.php");
if (isset($_POST['send'])) {
    if (isset($_POST['nom']) && isset($_POST['prenom']) && isset($_POST['mail'])&& isset($_POST['pass'])) {
        extract($_POST);
        $sql = "INSERT INTO users(nom,prenom,email,password)VALUES('$nom','$prenom','$mail','$pass')";
        if (mysqli_query($conn, $sql)) {
            header("location:acceuil.php");
        } else {
            header("location:index.php");
        }
    } else {
        header("location:acceuil.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <form action="" method="post" class="form">
            <h1 class="create">s'inscrire</h1>
            <label for="">nom</label>
            <input type="text" name="nom" class="title"><br>
            <label for="">prenom</label>
            <input type="text" name="prenom" class="title"><br>
            <label for="">email</label>
            <input type="email" name="mail"><br>
            <label for="">mot de passe</label>
            <input type="password" name="pass" id="pass"><br>
            <input type="submit" value="Inscription" name="send">
        </form>
    </div>
</body>

</html>