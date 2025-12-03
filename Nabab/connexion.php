<?php
$user = "root";
$mdp = "";
$db = "admin";
$server = "localhost";

$link= mysqli_connect($server, $user, $mdp, $db);
if($link)
{
    //echo "Connexion etablie";
}else
{
    die(mysqli_connect_error());
}
?>