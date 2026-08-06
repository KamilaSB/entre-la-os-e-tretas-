<?php
/**
 * QUERY STRING E $_GET
 *
 * A query string são dados enviados na URL após o caractere "?".
 * Exemplo: pagina.php?nome=Joao&idade=22
 *
 * Teste este arquivo acessando, por exemplo:
 * get-query-string.php?nome=Joao&idade=22&produto=Notebook&preco=3500&a=5&b=10&chave=php123
 */

// Exemplo 1: Capturando nome da URL
if (isset($_GET['nome'])) {
    echo "Olá, " . htmlspecialchars($_GET['nome']) . "<br>";
}

// Exemplo 2: Usando várias variáveis na URL
if (isset($_GET['produto']) && isset($_GET['preco'])) {
    echo "Produto: " . htmlspecialchars($_GET['produto']) . " - Preço: R$" . htmlspecialchars($_GET['preco']) . "<br>";
}

// Exemplo 3: Com condicional
if (isset($_GET['idade'])) {
    $idade = (int) $_GET['idade'];
    echo ($idade >= 18) ? "Maior de idade.<br>" : "Menor de idade.<br>";
}

// Exemplo 4: Somando valores enviados por GET
if (isset($_GET['a']) && isset($_GET['b'])) {
    $soma = (float) $_GET['a'] + (float) $_GET['b'];
    echo "Soma: $soma<br>";
}

// Exemplo 5: Verificação de chave via Query String
// Prática comum para sistemas de acesso com código ou chave secreta
if (isset($_GET['chave'])) {
    if ($_GET['chave'] === "php123") {
        echo "Acesso autorizado<br>";
    } else {
        echo "Chave incorreta<br>";
    }
} else {
    echo "Adicione ?chave=php123 na URL.<br>";
}
