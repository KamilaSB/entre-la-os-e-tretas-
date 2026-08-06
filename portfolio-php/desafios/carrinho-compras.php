<?php
/**
 * DESAFIO: Simulador de Carrinho de Compras
 *
 * Objetivo: sistema de soma de produtos com cálculo de frete automático.
 * - Produtos: A (R$ 50), B (R$ 80), C (R$ 120).
 * - Se o total for >= R$ 200, frete grátis. Caso contrário, +R$ 20 de frete.
 */

const PRECO_PRODUTO_A = 50;
const PRECO_PRODUTO_B = 80;
const PRECO_PRODUTO_C = 120;
const FRETE = 20;
const LIMITE_FRETE_GRATIS = 200;

function calcularTotalProduto(int $quantidade, float $preco): float
{
    return $quantidade * $preco;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho de Compras</title>
</head>
<body>
    <h1>Simulador de Carrinho de Compras</h1>
    <form method="get">
        Produto A (R$ 50,00) - Quantidade: <input type="number" name="qtdA" value="0" min="0"><br>
        Produto B (R$ 80,00) - Quantidade: <input type="number" name="qtdB" value="0" min="0"><br>
        Produto C (R$ 120,00) - Quantidade: <input type="number" name="qtdC" value="0" min="0"><br>
        <button type="submit">Calcular Total</button>
    </form>

    <?php if (isset($_GET['qtdA'], $_GET['qtdB'], $_GET['qtdC'])):
        $qtdA = (int) $_GET['qtdA'];
        $qtdB = (int) $_GET['qtdB'];
        $qtdC = (int) $_GET['qtdC'];

        $totalA = calcularTotalProduto($qtdA, PRECO_PRODUTO_A);
        $totalB = calcularTotalProduto($qtdB, PRECO_PRODUTO_B);
        $totalC = calcularTotalProduto($qtdC, PRECO_PRODUTO_C);

        $subtotal = $totalA + $totalB + $totalC;
        $freteGratis = $subtotal >= LIMITE_FRETE_GRATIS;
        $totalFinal = $freteGratis ? $subtotal : $subtotal + FRETE;
    ?>
        <h2>Resumo do Pedido</h2>
        <p>Produto A: <?= $qtdA ?> un. = R$ <?= number_format($totalA, 2, ',', '.') ?></p>
        <p>Produto B: <?= $qtdB ?> un. = R$ <?= number_format($totalB, 2, ',', '.') ?></p>
        <p>Produto C: <?= $qtdC ?> un. = R$ <?= number_format($totalC, 2, ',', '.') ?></p>
        <p>Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?></p>
        <p><?= $freteGratis ? "Frete grátis!" : "Frete: R$ " . number_format(FRETE, 2, ',', '.') ?></p>
        <h3>Total Final: R$ <?= number_format($totalFinal, 2, ',', '.') ?></h3>
    <?php endif; ?>
</body>
</html>
