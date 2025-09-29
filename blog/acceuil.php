<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    include "header.php";
    include "nav.php";
    ?>

    <div class="article">

        <h2 class="stat">Mes article</h2>
        <?php
        include("connectbd.php");
        $sql = "SELECT * FROM articles";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result) > 0) {
            ?>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="article_container">
                    <span style="font-size:20px">titre:</span><span><?= $row['titre'] ?></span><br>
                    <span style="font-size:20px">description: </span>
                    <br><span>"<?= $row['description'] ?>"</span><br>
                    <span style="font-size:20px">categorie: </span><span><?= $row['categorie'] ?></span><br>
                    <span><a href="update.php?id=<?= $row["id"] ?>"><button type="button"
                                class="btnmod">modifier</button></a></span>
                    <span><a href="delete.php?id=<?= $row["id"] ?>"><button type="button"
                                class="btnsupp">supprimer</button></a></span>
                </div>
                <?php
            }
        } else {
            echo "0 utilisateur";
        }
        ?>
    </div>
    <hr>
    <h2 class="stat">commentaire</h2>
    <form action="acceuil.php" method="post" class="form_comt">
        <input type="text" name="commentaire" class="input_comt" placeholder="Entrer votre commentaire ....">
        <input type="submit" value="envoit" class="comt">
    </form>
    <div>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $comment = $_POST['commentaire'];
            if (!empty($comment) && !empty($comment)) {
                $sql3 = "INSERT INTO commentaire(contenue)VALUES('$comment')";
                $result3 = mysqli_query($conn, $sql3);
                if ($result3) {
                    echo "
                    <div class='article_container'>
                    <span>$comment</span>
                    </div>";
                }

            }
        }

        ?>
    </div>
    <?php
    include("footer.php");
    ?>
</body>

</html>