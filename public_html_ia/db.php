<?php
$host = "localhost";
$user = "u751";
$pass = "333";
$banco = "dev";

$conexao = mysqli_connect($host, $user, $pass, $banco) or die(mysqli_connect_error());
mysqli_query($conexao, "SET time_zone = '-03:00'");
?>