<?php
include("connectbd.php");
if (isset($_POST['send'])) {
    if (isset($_POST['titre']) && isset($_POST['descript']) && isset($_POST['categ'])) {
        extract($_POST);
        $sql = "INSERT INTO articles(titre,description,categorie)VALUES('$titre','$descript','$categ')";
        if (mysqli_query($conn, $sql)) {
            header("location:acceuil.php");
        } else {
            header("location:create.php");
        }
    } else {
        header("location:create.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <?php
    include "header.php";
    include "nav.php";
    ?>
    <div class="container">
        <form action="" method="post" class="form">
            <h1 class="create">create</h1>
            <label for="">Titre</label>
            <input type="text" name="titre" class="title"><br>
            <label for="">description</label>
            <textarea name="descript" id="" cols="30" rows="10" class="textarea"></textarea><br>
            <label for="">categorie</label>
            <select name="categ" id="" class="option">
                <option value="facile">facile</option>
                <option value="difficile">difficile</option>
                <option value="expert">expert</option>
            </select><br>
            <input type="submit" value="Cree" name="send">
        </form>
    </div>
    <?php
    include("footer.php");
    ?>
</body>

</html>