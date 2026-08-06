<?php
/**
 * DESAFIO: Organização de Números e Fatoriais
 *
 * Gera uma lista de números de 1 a 15 e separa-os entre pares, ímpares
 * e primos usando três arrays diferentes. No final, exibe os três arrays
 * organizados e calcula o fatorial dos números primos.
 */

function ehPrimo(int $numero): bool
{
    if ($numero < 2) return false;
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i === 0) return false;
    }
    return true;
}

function fatorial(int $numero): int
{
    $resultado = 1;
    for ($i = 2; $i <= $numero; $i++) {
        $resultado *= $i;
    }
    return $resultado;
}

$pares = [];
$impares = [];
$primos = [];

for ($numero = 1; $numero <= 15; $numero++) {
    if ($numero % 2 === 0) {
        $pares[] = $numero;
    } else {
        $impares[] = $numero;
    }

    if (ehPrimo($numero)) {
        $primos[] = $numero;
    }
}

echo "<h2>Números Pares</h2>";
echo "<p>" . implode(", ", $pares) . "</p>";

echo "<h2>Números Ímpares</h2>";
echo "<p>" . implode(", ", $impares) . "</p>";

echo "<h2>Números Primos e seus Fatoriais</h2>";
foreach ($primos as $primo) {
    echo "<p>{$primo}! = " . fatorial($primo) . "</p>";
}
