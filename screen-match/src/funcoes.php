<?php
function exibeMensagemLancamento(int $ano): void
{
    if ($ano > 2022) {
        echo "Esse Filme é lançamento\n";
    } else if ($ano > 2020 && $ano <= 2022) {
        echo "Esse Filme ainda é novo\n";
    } else {
        echo "Esse filme é antigo\n";
    }
}
function incluidoNoPlano(bool $planoPrime, int $anoLancamento): bool
{
    return $planoPrime || $anoLancamento < 2020;
}
function criaFilme(string $nome, int $ano, float $nota, string $genero): array{
    return [
        "nome" => $nome,
        "ano" => $ano,
        "nota" => $nota,
        "genero" => $genero,
    ];
}