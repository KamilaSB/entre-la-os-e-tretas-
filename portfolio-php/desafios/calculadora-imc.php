<?php
/**
 * DESAFIO: Calculadora de IMC com Faixa Etária e Alerta
 *
 * Objetivo: calcular o IMC do usuário e classificar seu estado de saúde.
 * - Recebe peso, altura e idade via formulário GET.
 * - Classifica o IMC: abaixo do peso, normal, sobrepeso, obesidade.
 * - Se idade >= 60 e IMC fora da faixa normal (18.5 a 24.9), exibe alerta.
 */

function calcularIMC(float $peso, float $altura): float
{
    return $peso / ($altura ** 2);
}

function classificarIMC(float $imc): string
{
    if ($imc < 18.5) return "Abaixo do peso";
    if ($imc <= 24.9) return "Peso normal";
    if ($imc <= 29.9) return "Sobrepeso";
    return "Obesidade";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Calculadora de IMC</title>
</head>
<body>
    <h1>Calculadora de IMC</h1>
    <form method="get">
        Peso (kg): <input type="number" step="0.1" name="peso" required><br>
        Altura (m): <input type="number" step="0.01" name="altura" required><br>
        Idade: <input type="number" name="idade" required><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if (isset($_GET['peso'], $_GET['altura'], $_GET['idade'])):
        $peso = (float) $_GET['peso'];
        $altura = (float) $_GET['altura'];
        $idade = (int) $_GET['idade'];

        if ($peso > 0 && $altura > 0):
            $imc = calcularIMC($peso, $altura);
            $classificacao = classificarIMC($imc);
    ?>
        <h2>Resultado</h2>
        <p>Seu IMC é: <strong><?= number_format($imc, 2) ?></strong></p>
        <p>Classificação: <strong><?= $classificacao ?></strong></p>

        <?php if ($idade >= 60 && ($imc < 18.5 || $imc > 24.9)): ?>
            <p style="color: red;"><strong>⚠ Alerta:</strong> Idade acima de 60 anos com IMC fora da faixa normal. Recomenda-se acompanhamento médico.</p>
        <?php endif; ?>

    <?php else: ?>
        <p style="color:red">Peso e altura devem ser maiores que zero.</p>
    <?php endif; endif; ?>
</body>
</html>
