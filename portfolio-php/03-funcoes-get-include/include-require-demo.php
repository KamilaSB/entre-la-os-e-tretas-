<?php
/**
 * INCLUDE E REQUIRE
 *
 * - include: inclui um arquivo externo no código, mas NÃO interrompe a
 *   execução em caso de erro.
 * - require: igual ao include, mas causa erro fatal caso o arquivo não exista.
 * - require_once / include_once: garantem que o arquivo seja incluído
 *   apenas uma vez, evitando redeclaração de funções.
 *
 * Uso comum: reaproveitar cabeçalho, rodapé e menu em várias páginas.
 */

include 'includes/header.php';

echo "<p>Esta é uma página com conteúdo dinâmico.</p>";

include 'includes/footer.php';
