<?php
/**
 * $_SESSION
 *
 * Uma sessão é uma maneira de armazenar informações no servidor para uso
 * posterior, enquanto o usuário navega pelo site. O PHP associa cada
 * usuário a uma sessão usando um identificador exclusivo, normalmente
 * salvo em um cookie automático.
 *
 * Para que serve:
 * - Manter o usuário logado após preencher um formulário de login.
 * - Armazenar dados temporários (nome do usuário, itens do carrinho, etc).
 * - Compartilhar informações entre diferentes páginas da aplicação.
 *
 * Características:
 * - Informações salvas no servidor
 * - Desaparecem quando o navegador é fechado (por padrão)
 * - Mais seguras, pois não podem ser acessadas diretamente pelo usuário
 */

// Iniciar a sessão (sempre antes de qualquer saída HTML)
session_start();

if (isset($_GET['definir'])) {
    $_SESSION['nome'] = $_GET['definir'];
    header("Location: sessions.php");
    exit;
}

if (isset($_GET['sair'])) {
    session_destroy();
    header("Location: sessions.php");
    exit;
}

if (isset($_SESSION['nome'])) {
    echo "<p>Bem-vindo à sessão, " . htmlspecialchars($_SESSION['nome']) . "!</p>";
    echo '<a href="?sair=1">Encerrar sessão</a>';
} else {
    echo "<p>Nenhuma sessão ativa.</p>";
    echo '<form method="get">
            Nome: <input type="text" name="definir">
            <button type="submit">Iniciar sessão</button>
          </form>';
}
