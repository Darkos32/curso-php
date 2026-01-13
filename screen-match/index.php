<?php
require __DIR__ . "/src/modelo/traits/Avaliavel.php";
require __DIR__ . "/src/modelo/Avaliavel.php";
require __DIR__ . "/src/modelo/Episodio.php";
require __DIR__ . "/src/modelo/Genero.php";
require __DIR__ . "/src/modelo/Titulo.php";
require __DIR__ . "/src/modelo/Serie.php";
require __DIR__ . "/src/modelo/Filme.php";
require __DIR__ . "/src/Calculos/ConversorNotaEstrela.php"; 
require __DIR__ . "/src/Calculos/CalculadoraMaratona.php"; 

use src\modelo\{
    Episodio,Filme,Genero,Serie
};
echo "Bem-Vindo(a) ao Screen Match\n";



$filme = new Filme(nome:"Thor: Ragnarock",anoLancamento:2022,genero:Genero::SuperHeroi,duracaoEmMinutos:180);

$filme->avalia(8);
$filme->avalia(10);
$filme->avalia(8);
$serie = new Serie("Lost", 2007, Genero::Drama, 10, 22, 50);
$calculadora = new CalculadoraMaratona();
$calculadora->inclui($filme);
$calculadora->inclui($serie);
$ep = new Episodio(nome: "piloto", numero: 1, serie: $serie);
echo $calculadora->getDuracaoMaratona();
$conversor = new ConversorNotaEstrela();

echo "\nO filme $filme->nome está avaliado com ". $conversor->converte($filme)  .  " estrelas";