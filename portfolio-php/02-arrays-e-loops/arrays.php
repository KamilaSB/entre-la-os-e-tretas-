<?php
/**
 * ARRAYS EM PHP
 * Arrays armazenam múltiplos valores dentro de uma única variável.
 */

echo "<h2>Arrays Simples (Indexados)</h2>";
$frutas = ["Maçã", "Banana", "Laranja", "Uva", "Melancia"];
foreach ($frutas as $fruta) {
    echo "<p>Fruta: $fruta</p>";
}

echo "<h2>Arrays Associativos</h2>";
// Utilizam chaves nomeadas em vez de índices numéricos.
$pessoa = [
    "nome" => "João",
    "idade" => 25,
    "cidade" => "São Paulo"
];
echo "<p>Nome: {$pessoa['nome']} - Idade: {$pessoa['idade']} - Cidade: {$pessoa['cidade']}</p>";

echo "<h2>Arrays Multidimensionais</h2>";
// Permitem armazenar arrays dentro de outros arrays.
$produtos = [
    ["nome" => "Celular", "preco" => 1200],
    ["nome" => "Notebook", "preco" => 3500],
    ["nome" => "Tablet", "preco" => 900]
];
foreach ($produtos as $produto) {
    echo "<p>Produto: {$produto['nome']} - Preço: R$ {$produto['preco']}</p>";
}

echo "<hr><h2>Cadastro e Listagem de Produtos (com média de preço)</h2>";
$produtos = [
    ["nome" => "Celular", "preco" => 1500, "categoria" => "Eletrônicos"],
    ["nome" => "Geladeira", "preco" => 3500, "categoria" => "Eletrodomésticos"],
    ["nome" => "Sofá", "preco" => 1200, "categoria" => "Móveis"],
    ["nome" => "Notebook", "preco" => 4000, "categoria" => "Eletrônicos"]
];

echo "<h3>Lista de Produtos</h3>";
$totalPreco = 0;
$quantidadeProdutos = count($produtos);

foreach ($produtos as $produto) {
    echo "<p><strong>Nome:</strong> {$produto['nome']} | <strong>Preço:</strong> R$ "
        . number_format($produto['preco'], 2, ',', '.') . " | <strong>Categoria:</strong> {$produto['categoria']}</p>";

    $totalPreco += $produto['preco'];
}

echo "<h4>Média de Preços: R$ " . number_format($totalPreco / $quantidadeProdutos, 2, ',', '.') . "</h4>";

echo "<hr><h2>Controle de Presença de Alunos</h2>";
$alunos = ["Ana", "Carlos", "Beatriz", "Daniel", "Fernanda", "Gustavo"];

foreach ($alunos as $aluno) {
    $presenca = rand(0, 1) ? "Presente" : "Ausente";
    $cor = ($presenca == "Presente") ? "green" : "red";
    echo "<p style='color: $cor;'><strong>$aluno:</strong> $presenca</p>";
}
