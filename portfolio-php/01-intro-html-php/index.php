<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP e HTML</title>
</head>
<body>
    <h1>Olá, Mundo!</h1>
    <p>
        <?php
            // echo é usado para exibir conteúdo dinâmico na página.
            // date() retorna a data/hora atual do servidor.
            echo "Hoje é " . date("d/m/Y") . " e são " . date("H:i") . " horas.";
        ?>
    </p>

    <?php
        // Variáveis em PHP começam com $
        $mensagem = "Seja bem-vindo ao nosso site!";
        echo "<p>" . $mensagem . "</p>";
    ?>
</body>
</html>
