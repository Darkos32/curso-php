<?php

echo "Bem-Vindo(a) ao Screen Match\n";

$nomeFilme = "Top Gun - Maverick";
$anoLancamento = $argv[1] ?? "não conhecido";
$nota = 8.8;
$incluidoNoPLano = true;

echo 'Nome do filme: ' . $nomeFilme . "\n";
echo "Ano do filme: $anoLancamento";