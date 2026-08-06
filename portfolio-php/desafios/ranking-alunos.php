<?php
/**
 * DESAFIO: Relatório de Notas de Alunos com match e Ranking
 *
 * Armazena o nome e as três notas de cada aluno, calcula a média e
 * classifica o status usando match(). No final, ordena os alunos pelo
 * maior desempenho (usort) e exibe a média geral da turma.
 */

function situacao(float $media): string
{
    return match (true) {
        $media >= 9 => "Aprovado com Excelência",
        $media >= 7 => "Aprovado",
        $media >= 5 => "Recuperação",
        default => "Reprovado",
    };
}

$alunos = [
    "Mariana" => [9.5, 8.5, 9.0],
    "Ricardo"  => [6.0, 5.5, 6.5],
    "Beatriz"  => [4.0, 5.0, 4.5],
];

$ranking = [];
$somaMedias = 0;

foreach ($alunos as $nome => $notas) {
    $media = array_sum($notas) / count($notas);
    $somaMedias += $media;

    $ranking[] = [
        "nome" => $nome,
        "media" => $media,
        "status" => situacao($media),
    ];
}

// Ordena por maior média primeiro
usort($ranking, fn($a, $b) => $b['media'] <=> $a['media']);

echo "<h2>Ranking de Alunos</h2>";
foreach ($ranking as $aluno) {
    echo "<p>{$aluno['nome']} - Média: " . number_format($aluno['media'], 1) . " - Status: {$aluno['status']}</p>";
}

$mediaGeral = $somaMedias / count($alunos);
echo "<h3>Média Geral da Turma: " . number_format($mediaGeral, 2) . "</h3>";
