<?php
if ($_SESSION['usuario']['tipo'] !== 'admin') {
    echo '<p>Acesso negado.</p>';
    return;
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados = [
        'titulo' => $_POST['titulo'] ?? '',
        'categoria' => $_POST['categoria'] ?? '',
        'descricao' => $_POST['descricao'] ?? '',
        'autor' => $_POST['autor'] ?? 'Anônimo'
    ];
    $erros = validarFormularioFofoca($dados);
    if (empty($erros)) {
        adicionarFofoca($dados['titulo'], $dados['categoria'], $dados['descricao'], $dados['autor']);
        $mensagem = 'Fofoca cadastrada com sucesso!';
    } else {
        $mensagem = implode('<br>', $erros);
    }
}
?>
<h2>Cadastrar Nova Fofoca</h2>
<?php if ($mensagem): ?>
    <p><?= $mensagem ?></p>
<?php endif; ?>
<form method="post">
    <label>Título: <input type="text" name="titulo" required></label><br>
    <label>Categoria:
        <select name="categoria" required>
            <option value="">Selecione</option>
            <option value="Celebridades">Celebridades</option>
            <option value="Política">Política</option>
            <option value="Folclore">Folclore</option>
            <option value="Notas da Comunidade">Notas da Comunidade</option>
        </select>
    </label><br>
    <label>Descrição: <textarea name="descricao" required></textarea></label><br>
    <label>Autor (opcional): <input type="text" name="autor"></label><br>
    <button type="submit">Cadastrar</button>
</form>