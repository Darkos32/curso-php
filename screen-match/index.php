<?php


require __DIR__ . "/src/modelo/Filme.php";
echo "Bem-Vindo(a) ao Screen Match\n";



$filme = new Filme();
$filme->anoLancamento = 2022;
$filme->genero = "Super-Herói";
$filme->nota = 7.8;
$filme->nome = "Thor: Ragnarock";

var_dump($filme);