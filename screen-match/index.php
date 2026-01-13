<?php

require __DIR__ . "/autoload.php";

use src\modelo\{
    Episodio,Filme,Genero,Serie
};

use src\calculos\{
    ConversorNotaEstrela,CalculadoraMaratona
};

use src\exceptions\NotaInvalidaException;
echo "Bem-Vindo(a) ao Screen Match\n";



$filme = new Filme(nome:"Thor: Ragnarock",anoLancamento:2022,genero:Genero::SuperHeroi,duracaoEmMinutos:180);
try {
    $filme->avalia(nota: -1);
    $filme->avalia(10);
    $filme->avalia(8);    
} catch (NotaInvalidaException $e) {
    echo "Algo aconteceu " . $e->getMessage() . "\n";
}

$serie = new Serie("Lost", 2007, Genero::Drama, 10, 22, 50);
$calculadora = new CalculadoraMaratona();
$calculadora->inclui($filme);
$calculadora->inclui($serie);
$ep = new Episodio(nome: "piloto", numero: 1, serie: $serie);
echo $calculadora->getDuracaoMaratona();
$conversor = new ConversorNotaEstrela();

echo "\nO filme $filme->nome está avaliado com ". $conversor->converte($filme)  .  " estrelas";