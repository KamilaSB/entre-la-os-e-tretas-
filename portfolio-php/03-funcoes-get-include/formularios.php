<?php
/**
 * FORMULÁRIOS (GET)
 * Demonstra como capturar dados de formulários HTML usando o método GET,
 * combinando com funções para processar as respostas.
 */

function mensagemIdade(int $idade): string
{
    if ($idade >= 60) return "Idoso.";
    if ($idade >= 18) return "Adulto.";
    return "Menor de idade.";
}

function classificarIdade(int $idade): string
{
    if ($idade < 12) return "Criança";
    if ($idade < 18) return "Adolescente";
    if ($idade < 60) return "Adulto";
    return "Idoso";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Formulários GET</title>
</head>
<body>
    <h2>Cadastro simples</h2>
    <form method="get" action="">
        Nome: <input type="text" name="nome"><br>
        Idade: <input type="number" name="idade"><br>
        Produto: <input type="text" name="produto"><br>
        Preço: <input type="number" name="preco"><br>
        <button type="submit">Enviar</button>
    </form>

    <?php if (isset($_GET['nome'])): ?>
        <p>Nome: <?= htmlspecialchars($_GET['nome']) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['idade'])):
        $idade = (int) $_GET['idade']; ?>
        <p>Idade daqui a 5 anos: <?= $idade + 5 ?></p>
        <p><?= mensagemIdade($idade) ?></p>
        <p>Classificação: <?= classificarIdade($idade) ?></p>
    <?php endif; ?>

    <?php if (isset($_GET['produto']) && isset($_GET['preco'])): ?>
        <p>Produto: <?= htmlspecialchars($_GET['produto']) ?> custa R$<?= htmlspecialchars($_GET['preco']) ?></p>
    <?php endif; ?>

    <?php if (!empty($_GET['nome']) && !empty($_GET['idade']) && !empty($_GET['produto']) && !empty($_GET['preco'])): ?>
        <p>
            <?= htmlspecialchars($_GET['nome']) ?> tem <?= htmlspecialchars($_GET['idade']) ?> anos
            e comprou <?= htmlspecialchars($_GET['produto']) ?> por R$<?= htmlspecialchars($_GET['preco']) ?>
        </p>
    <?php endif; ?>

    <hr>
    <h2>Calcular média</h2>
    <form method="get">
        Nota 1: <input type="number" step="0.1" name="nota1"><br>
        Nota 2: <input type="number" step="0.1" name="nota2"><br>
        <button type="submit">Calcular</button>
    </form>
    <?php
    function calcularMedia(float $n1, float $n2): float
    {
        return ($n1 + $n2) / 2;
    }

    if (isset($_GET['nota1']) && isset($_GET['nota2'])) {
        $media = calcularMedia((float) $_GET['nota1'], (float) $_GET['nota2']);
        echo "<p>Média: $media<br>";
        echo ($media >= 7) ? "Aprovado</p>" : "Reprovado</p>";
    }
    ?>
</body>
</html>
