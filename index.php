<?php
session_start();
require_once 'funcoes.php';


if (!isset($_SESSION['fofocas'])) {
    $_SESSION['fofocas'] = [
        ['id' => 1, 'titulo' => 'Novela das 9: Atriz se desentende com diretor', 'categoria' => 'Celebridades', 'descricao' => 'Climão nos bastidores...', 'autor' => 'Anônimo'],
        ['id' => 2, 'titulo' => 'Lenda Urbana: A Loira do Banheiro', 'categoria' => 'Folclore', 'descricao' => 'História clássica das escolas...', 'autor' => 'Zé do Povo']
    ];
}
if (!isset($_SESSION['usuarios'])) {
    $_SESSION['usuarios'] = [
        ['id' => 1, 'nome' => 'Admin', 'email' => 'admin@lacosetretas.com', 'senha' => 'admin', 'tipo' => 'admin'],
        ['id' => 2, 'nome' => 'Cliente', 'email' => 'cliente@email.com', 'senha' => 'cliente', 'tipo' => 'cliente']
    ];
}


$pagina = isset($_GET['page']) ? $_GET['page'] : 'home';
$usuarioLogado = isset($_SESSION['usuario']);


if (isset($_COOKIE['ultima_visita'])) {
    $ultimaVisita = $_COOKIE['ultima_visita'];

    if ($pagina == 'home') {
        echo "<p style='background:#eee; padding:8px; text-align:center;'>Sua última visita foi em: $ultimaVisita</p>";
    }
}

setcookie('ultima_visita', date('d/m/Y H:i:s'), time() + (86400 * 30), "/");


include 'header.php';

switch ($pagina) {
    case 'login':
        include 'login.php';
        break;
    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;
    case 'cadastrar':
        if ($usuarioLogado && $_SESSION['usuario']['tipo'] === 'admin') {
            include 'cadastrar_fofoca.php';
        } else {
            echo '<p>Acesso restrito. Faça login como administrador.</p>';
        }
        break;
    case 'listar':
        if ($usuarioLogado && $_SESSION['usuario']['tipo'] === 'admin') {
            include 'listar_fofocas.php';
        } else {
            echo '<p>Acesso restrito. Faça login como administrador.</p>';
        }
        break;
    case 'catalogo':
        include 'catalogo.php';
        break;
    default:
        echo '<h1>Bem-vindo ao Entre Laços e Tretas</h1>';
        echo '<p>Seu portal de fofocas, notas da comunidade e histórias folclóricas.</p>';
        if (!$usuarioLogado) {
            echo '<p><a href="index.php?page=login">Faça login</a> para acessar mais funcionalidades.</p>';
        }
        break;
}

include 'footer.php';
?>