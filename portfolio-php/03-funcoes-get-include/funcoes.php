<?php
/**
 * FUNÇÕES EM PHP
 * Funções são blocos de código reutilizáveis que ajudam a organizar
 * e reaproveitar a lógica do programa.
 */

// Função simples com parâmetro e retorno
function saudacao(string $nome): string
{
    return "Olá, $nome!";
}
echo saudacao("Maria") . "<br>";

// Função que calcula média
function calcularMedia(float $n1, float $n2): float
{
    return ($n1 + $n2) / 2;
}
echo calcularMedia(7, 9) . "<br>";

// Função com valor padrão (parâmetro opcional)
function boasVindas(string $nome = "Visitante"): string
{
    return "Bem-vindo, $nome!";
}
echo boasVindas() . "<br>";

// Função que retorna true ou false
function maiorDeIdade(int $idade): bool
{
    return $idade >= 18;
}
echo (maiorDeIdade(20) ? "Maior" : "Menor") . "<br>";

// Função que imprime tabela de multiplicar (usa loop for internamente)
function tabuada(int $num): void
{
    for ($i = 1; $i <= 10; $i++) {
        echo "$num x $i = " . ($num * $i) . "<br>";
    }
}
tabuada(5);
