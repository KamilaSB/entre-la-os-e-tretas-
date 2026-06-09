<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['tipo'] !== 'admin') {
    die('Acesso negado.');
}

require_once 'funcoes.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    excluirFofoca($id);
}
header('Location: index.php?page=listar');
exit;
?>