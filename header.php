<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Entre Laços e Tretas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <a href="index.php">Home</a>
        <?php if (isset($_SESSION['usuario'])): ?>
            <?php if ($_SESSION['usuario']['tipo'] === 'admin'): ?>
                <a href="index.php?page=cadastrar">Cadastrar Fofoca</a>
                <a href="index.php?page=listar">Listar Fofocas</a>
            <?php endif; ?>
            <a href="index.php?page=catalogo">Catálogo</a>
            <span style="color:white;">Olá, <?= $_SESSION['usuario']['nome'] ?></span>
            <a href="index.php?page=logout">Sair</a>
            <?php if (isset($_COOKIE['lembrar_email'])): ?>
                <small style="color:lightyellow;">(E-mail lembrado)</small>
            <?php endif; ?>
        <?php else: ?>
            <a href="index.php?page=login">Login</a>
        <?php endif; ?>
    </nav>
    <hr>