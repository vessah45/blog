<?php
$mot_de_passe_correct = "ADMIN";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mot_de_passe_enter = $_POST["password"];
    if ($mot_de_passe_enter === $mot_de_passe_correct) {
        header("location:administration.php");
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
    include "header.php";
    include "nav.php";
    ?>

    <div class="container">
        <form action="pass.php" method="POST" class="form"><Label>MOT DE PASSE</Label>
            <input type="password" name="password" id="pass"><br>
            <input type="submit" value="Inscription" name="send">
        </form>
    </div>

    <?php
    include("footer.php");
    ?>
</body>

</html>