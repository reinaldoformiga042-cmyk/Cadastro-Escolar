<?php
$host = "localhost";
$port = 3303;
$user = "root";
$password = "alunolab"; 
$dbname = "matricula_escolar";

$con = new mysqli($host, $user, $password, $dbname, $port);

if ($con->connect_error) {
    die("Falha na conexão: " . $con->connect_error);
}
?>

