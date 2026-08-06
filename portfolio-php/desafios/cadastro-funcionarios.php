<?php
/**
 * DESAFIO: Cadastro e Classificação de Funcionários
 *
 * Cada funcionário tem nome, idade e salário. O sistema classifica os
 * funcionários com base na faixa salarial usando match(), e exibe a
 * idade média e a quantidade de funcionários por nível.
 */

function classificarSalario(float $salario): string
{
    return match (true) {
        $salario < 3000 => "Júnior",
        $salario >= 3000 && $salario <= 6000 => "Pleno",
        default => "Sênior",
    };
}

$funcionarios = [
    ["nome" => "Carlos", "idade" => 22, "salario" => 2800],
    ["nome" => "Ana", "idade" => 30, "salario" => 4500],
    ["nome" => "João", "idade" => 35, "salario" => 7000],
];

$somaIdades = 0;
$contagemPorNivel = ["Júnior" => 0, "Pleno" => 0, "Sênior" => 0];

echo "<h2>Funcionários</h2>";
foreach ($funcionarios as $funcionario) {
    $cargo = classificarSalario($funcionario['salario']);
    $contagemPorNivel[$cargo]++;
    $somaIdades += $funcionario['idade'];

    echo "<p><strong>Nome:</strong> {$funcionario['nome']} | "
        . "<strong>Idade:</strong> {$funcionario['idade']} | "
        . "<strong>Salário:</strong> R$ " . number_format($funcionario['salario'], 2, ',', '.') . " | "
        . "<strong>Cargo:</strong> $cargo</p>";
}

$idadeMedia = $somaIdades / count($funcionarios);
echo "<h3>Idade Média: " . number_format($idadeMedia, 2, ',', '.') . " anos</h3>";

echo "<h3>Quantidade por Classificação:</h3>";
foreach ($contagemPorNivel as $nivel => $quantidade) {
    echo "<p>$nivel: $quantidade funcionário(s)</p>";
}
