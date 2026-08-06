<?php
/**
 * $_COOKIE
 *
 * Um cookie é um pequeno arquivo de texto armazenado no computador do
 * usuário pelo navegador. Contém informações que podem ser enviadas de
 * volta ao servidor a cada requisição. Cookies são criados pelo servidor,
 * mas ficam fisicamente no navegador (client-side).
 *
 * Para que serve:
 * - Lembrar o nome do usuário entre visitas ao site.
 * - Armazenar preferências (idioma, modo noturno, etc).
 * - Controlar estatísticas de visitação.
 *
 * Características:
 * - Armazenado no navegador (client-side)
 * - Possui data de expiração (minutos, dias ou meses)
 * - Não recomendado para dados confidenciais
 */

// Criar cookie com duração de 1 hora
if (isset($_GET['definir'])) {
    setcookie("usuario", $_GET['definir'], time() + 3600);
    header("Location: cookies.php");
    exit;
}

// Deletar cookie (expiração no passado)
if (isset($_GET['remover'])) {
    setcookie("usuario", "", time() - 3600);
    header("Location: cookies.php");
    exit;
}

// Acessar cookie
if (isset($_COOKIE["usuario"])) {
    echo "<p>Olá, " . htmlspecialchars($_COOKIE["usuario"]) . "!</p>";
    echo '<a href="?remover=1">Esquecer usuário</a>';
} else {
    echo "<p>Nenhum usuário salvo em cookie.</p>";
    echo '<form method="get">
            Nome: <input type="text" name="definir">
            <button type="submit">Salvar em cookie</button>
          </form>';
}
