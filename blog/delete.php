<?php
$articles_id=$_GET['id'];
include 'connectbd.php';
$sql = "DELETE FROM articles WHERE id = $articles_id";
if(mysqli_query($conn,$sql)){
    header("location:index.php");
}
?>