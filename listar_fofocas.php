<?php
if ($_SESSION['usuario']['tipo'] !== 'admin') {
    echo '<p>Acesso negado.</p>';
    return;
}

$fofocas = listarFofocas();
?>
<h2>Lista de Fofocas Cadastradas</h2>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Categoria</th>
        <th>Autor</th>
        <th>Ações</th>
    </tr>
    <?php foreach ($fofocas as $fofoca): ?>
    <tr>
        <td><?= $fofoca['id'] ?></td>
        <td><?= htmlspecialchars($fofoca['titulo']) ?></td>
        <td><?= $fofoca['categoria'] ?></td>
        <td><?= htmlspecialchars($fofoca['autor']) ?></td>
        <td>
            <a href="excluir_fofoca.php?id=<?= $fofoca['id'] ?>" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>