<?php

$host = '127.0.0.1:3306';
$user = 'root';
$password = 'positivo';
$database = 'LacosETretas';


$conexao = new mysqli($host, $user, $password, $database);


if ($conexao->connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}


$conexao->set_charset("utf8");
?>