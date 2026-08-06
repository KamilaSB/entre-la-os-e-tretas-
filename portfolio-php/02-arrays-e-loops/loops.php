<?php
/**
 * LOOPS EM PHP
 * Demonstração dos 4 principais tipos de loop.
 */

echo "<h2>Loop while</h2>";
// Repete um bloco de código enquanto a condição for verdadeira.
$contador = 1;
while ($contador <= 5) {
    echo "<p>While - Contador: $contador</p>";
    $contador++; // Incrementa o contador a cada iteração
}

echo "<h2>Loop do-while</h2>";
// Sempre executa pelo menos uma vez antes de verificar a condição.
$contador = 1;
do {
    echo "<p>Do-While - Contador: $contador</p>";
    $contador++;
} while ($contador <= 5);

echo "<h2>Loop for</h2>";
// Define inicialização, condição e incremento em uma única linha.
for ($i = 1; $i <= 5; $i++) {
    echo "<p>For - Contador: $i</p>";
}

echo "<h2>Loop foreach</h2>";
// Ideal para percorrer arrays, permitindo acessar valores e índices.
$nomes = ["Ana", "Pedro", "Mariana", "José", "Carla"];
foreach ($nomes as $indice => $nome) {
    echo "<p>Índice: $indice - Nome: $nome</p>";
}
