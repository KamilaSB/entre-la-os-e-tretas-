<?php
/**
 * DESAFIO: Gerenciamento de Estoque
 *
 * Sistema de gerenciamento de estoque para uma loja. Armazena os produtos
 * disponíveis com nome, quantidade, preço unitário e categoria.
 *
 * O sistema:
 * - Exibe uma lista formatada dos produtos.
 * - Calcula o valor total do estoque.
 * - Exibe a média de preços.
 * - Exibe a categoria mais presente no estoque.
 */

$produtos = [
    ["nome" => "Celular",   "quantidade" => 10, "preco" => 1500, "categoria" => "Eletrônicos"],
    ["nome" => "Geladeira", "quantidade" => 5,  "preco" => 3500, "categoria" => "Eletrodomésticos"],
    ["nome" => "Sofá",      "quantidade" => 3,  "preco" => 1200, "categoria" => "Móveis"],
    ["nome" => "Notebook",  "quantidade" => 7,  "preco" => 4000, "categoria" => "Eletrônicos"],
];

echo "<h1>Lista de Produtos</h1>";

$valorTotalEstoque = 0;
$somaPrecos = 0;
$contagemCategorias = []; // array auxiliar para contar produtos por categoria

foreach ($produtos as $produto) {
    echo "<p><strong>Nome:</strong> {$produto['nome']} | "
        . "<strong>Quantidade:</strong> {$produto['quantidade']} | "
        . "<strong>Preço:</strong> R$ " . number_format($produto['preco'], 2, ',', '.') . " | "
        . "<strong>Categoria:</strong> {$produto['categoria']}</p>";

    $valorTotalEstoque += $produto['preco'] * $produto['quantidade'];
    $somaPrecos += $produto['preco'];

    $categoria = $produto['categoria'];
    $contagemCategorias[$categoria] = ($contagemCategorias[$categoria] ?? 0) + 1;
}

$mediaPrecos = $somaPrecos / count($produtos);

// Determina a categoria mais presente
arsort($contagemCategorias); // ordena do maior para o menor
$categoriaMaisPresente = array_key_first($contagemCategorias);

echo "<h3>Valor Total do Estoque: R$ " . number_format($valorTotalEstoque, 2, ',', '.') . "</h3>";
echo "<h3>Média de Preços: R$ " . number_format($mediaPrecos, 2, ',', '.') . "</h3>";
echo "<h3>Categoria Mais Presente: $categoriaMaisPresente</h3>";
