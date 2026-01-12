<?php

function exibeMensagemLancamento($ano)
{
    if ($ano > 2022) {
        echo "Esse Filme é lançamento\n";
    } else if ($ano > 2020 && $ano <= 2022) {
        echo "Esse Filme ainda é novo\n";
    } else {
        echo "Esse filme é antigo\n";
    }
}

echo "Bem-Vindo(a) ao Screen Match\n";

$nomeFilme = "Top Gun - Maverick";
$nomeFilme = "Thor: Ragnarock";
$nomeFilme = "Se beber não case";
$anoLancamento = $argv[1] ?? "não conhecido";

$notas  = [];
for($i = 2; $i<count($argv);$i++){
    $notas[] = (float)$argv[$i];
}
$somaNotas = 0;
foreach($notas as $nota){
    $somaNotas+=$nota;
}
var_dump($notas);
$notaFilme= $somaNotas /count($notas);
$incluidoNoPLano = true;

echo 'Nome do filme: ' . $nomeFilme . "\n";
echo "Ano do filme: $anoLancamento\n";
echo "Nota do filme: $notaFilme\n";

exibeMensagemLancamento($anoLancamento);

$genero = match ($nomeFilme) {
    "Top Gun - Maverick" => "Ação",
    "Thor: Ragnarock" => "Super-Herói",
    "Se beber não case" =>"Comédia",
    default => "Gênero Desconhecido",
};
echo $genero;