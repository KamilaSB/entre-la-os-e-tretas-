<?php
/**
 * DESAFIO: Autenticação e Salário com Bônus
 *
 * Objetivo: sistema de login simples com cálculo de salário com bônus.
 * - Captura via GET: nome, senha, cargo, salário base e hora atual.
 * - Calcula salário com bônus (20% gerente, 10% demais).
 * - Exibe saudação com base na hora enviada (manhã, tarde, noite).
 * - Só permite o cálculo se a senha for "php2025".
 */

function calcularSalarioComBonus(float $salarioBase, string $cargo): float
{
    $percentualBonus = (strtolower($cargo) === "gerente") ? 0.20 : 0.10;
    return $salarioBase + ($salarioBase * $percentualBonus);
}

function saudacaoPorHorario(int $hora): string
{
    if ($hora < 12) return "Bom dia";
    if ($hora < 18) return "Boa tarde";
    return "Boa noite";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login + Salário com Bônus</title>
</head>
<body>
    <h1>Cálculo de Salário com Bônus</h1>
    <form method="get">
        Nome: <input type="text" name="nome" required><br>
        Senha: <input type="password" name="senha" required><br>
        Cargo: <input type="text" name="cargo" placeholder="Ex: Gerente, Analista..." required><br>
        Salário base: <input type="number" step="0.01" name="salario" required><br>
        Hora atual (0-23): <input type="number" min="0" max="23" name="hora" required><br>
        <button type="submit">Calcular</button>
    </form>

    <?php if (isset($_GET['nome'], $_GET['senha'], $_GET['cargo'], $_GET['salario'], $_GET['hora'])): ?>

        <?php if ($_GET['senha'] === "php2025"):
            $saudacao = saudacaoPorHorario((int) $_GET['hora']);
            $salarioFinal = calcularSalarioComBonus((float) $_GET['salario'], $_GET['cargo']);
        ?>
            <h2><?= $saudacao ?>, <?= htmlspecialchars($_GET['nome']) ?>!</h2>
            <p>Cargo: <?= htmlspecialchars($_GET['cargo']) ?></p>
            <p>Salário com bônus: R$ <?= number_format($salarioFinal, 2, ',', '.') ?></p>
        <?php else: ?>
            <p style="color:red">Acesso negado.</p>
        <?php endif; ?>

    <?php endif; ?>
</body>
</html>
