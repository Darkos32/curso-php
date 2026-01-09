<?php

echo "Bem-Vindo(a) ao Screen Match\n";

$nomeFilme = "Top Gun - Maverick";
$nomeFilme = "Thor: Ragnarock";
$nomeFilme = "Se beber não case";
$anoLancamento = $argv[1] ?? "não conhecido";
$nota = 8.8;
$incluidoNoPLano = true;

echo 'Nome do filme: ' . $nomeFilme . "\n";
echo "Ano do filme: $anoLancamento\n";

if ($anoLancamento>2022){
    echo "Esse Filme é lançamento\n";
}else if($anoLancamento>2020 && $anoLancamento<=2022){
    echo "Esse Filme ainda é novo\n";
}else{
    echo "Esse filme é antigo\n";
}
$genero = match ($nomeFilme) {
    "Top Gun - Maverick" => "Ação",
    "Thor: Ragnarock" => "Super-Herói",
    "Se beber não case" =>"Comédia",
    default => "Gênero Desconhecido",
};
echo $genero;