<h2>Catálogo de Fofocas</h2>
<?php 
$fofocas = listarFofocas();
if (empty($fofocas)): ?>
    <p>Nenhuma fofoca cadastrada ainda.</p>
<?php else: ?>
    <?php foreach ($fofocas as $fofoca): ?>
    <div style="border:1px solid #ccc; margin:10px; padding:10px;">
        <h3><?= htmlspecialchars($fofoca['titulo']) ?></h3>
        <p><strong>Categoria:</strong> <?= $fofoca['categoria'] ?></p>
        <p><?= nl2br(htmlspecialchars($fofoca['descricao'])) ?></p>
        <p><em>Por: <?= htmlspecialchars($fofoca['autor']) ?></em></p>
    </div>
    <?php endforeach; ?>
<?php endif; ?>