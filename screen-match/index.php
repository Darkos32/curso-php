<?php

require __DIR__ . "/src/funcoes.php";
require __DIR__ . "/src/modelo/Filme.php";
echo "Bem-Vindo(a) ao Screen Match\n";

$nomeFilme = "Top Gun - Maverick";
$nomeFilme = "Thor: Ragnarock";
$nomeFilme = "Se beber não case";
$anoLancamento = $argv[1] ?? "não conhecido";
$planoPrime  = true;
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
$incluidoNoPlano = incluidoNoPlano($planoPrime,$anoLancamento);
$genero = match ($nomeFilme) {
    "Top Gun - Maverick" => "Ação",
    "Thor: Ragnarock" => "Super-Herói",
    "Se beber não case" =>"Comédia",
    default => "Gênero Desconhecido",
};

$filme = criaFilme(nome: $nomeFilme, ano: $anoLancamento, nota: $notaFilme, genero: $genero);
echo 'Nome do filme: ' . $filme->nome . "\n";
echo "Ano do filme: $filme->anoLancamento\n";
echo "Nota do filme: $filme->nota\n";
echo "Gênero do filme: $filme->genero\n";
echo "Incluido no plano? $incluidoNoPlano\n";

exibeMensagemLancamento($anoLancamento);