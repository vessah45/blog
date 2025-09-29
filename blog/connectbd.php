<?php
$host='localhost';
$username="root";
$passDb="";
$dbname="article";
$conn= mysqli_connect($host,$username,$passDb,$dbname);
if(!$conn){
    die("connection echouer".mysqli_connect_error());
}
?>