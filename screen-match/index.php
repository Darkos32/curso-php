<?php

require __DIR__ . "/src/modelo/Genero.php";
require __DIR__ . "/src/modelo/Titulo.php";
require __DIR__ . "/src/modelo/Serie.php";
require __DIR__ . "/src/modelo/Filme.php";
echo "Bem-Vindo(a) ao Screen Match\n";



$filme = new Filme(nome:"Thor: Ragnarock",anoLancamento:2022,genero:Genero::SuperHeroi,duracaoEmMinutos:180);

$filme->avalia(8);
$filme->avalia(9);
$filme->avalia(8);

var_dump($filme);

echo $filme->media();