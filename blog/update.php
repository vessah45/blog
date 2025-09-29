<?php
include("connectbd.php");
$articles_id = $_GET['id'];
if (isset($_POST['send'])) {
    if (
        isset($_POST['titre']) && isset($_POST['descript']) && isset($_POST['categ']) &&
        $_POST['descript'] != "" && $_POST['titre'] != "" && $_POST['categ'] != ""
    ) {
        extract($_POST);
        $sql = "UPDATE articles SET titre='$titre',categorie='$categ',description='$descript' WHERE id = $articles_id ";
        if (mysqli_query($conn, $sql)) {
            header("location:acceuil.php");
        } else {
            header("location:update.php");
        }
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
    <?php
    include("connectbd.php");
    $sql = "SELECT * FROM articles WHERE id = $articles_id";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="container">
            <form action="" method="post" class="form">
                <h1 class="update">update</h1>
                <label for="">titre</label>
                <input type="text" name="titre" value="<?= $row['titre'] ?>">
                <label for="">description</label>
                <textarea name="descript" id="" cols="30" rows="10" value="<?= $row['description'] ?>"></textarea>
                <label for="">categorie</label>
                <select name="categ" id="" value="<?= $row['categorie'] ?>">
                    <option value="facile">facile</option>
                    <option value="difficile">difficile</option>
                    <option value="expert">expert</option>
                </select>
                <input type="submit" value="Modifier" name="send">
            </form>

        </div>
        <?php
    }
    ?>
</body>

</html>