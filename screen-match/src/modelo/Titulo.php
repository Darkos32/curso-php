<?php

namespace src\modelo;
use src\modelo\traits\Avaliavel as AvaliavelTrait;
abstract class Titulo implements Avaliavel
{
    use AvaliavelTrait;
    
    public function __construct(
        public readonly string $nome,
        public readonly int $anoLancamento,
        public readonly Genero $genero,
    ) {
        
    }
    
    abstract  function duracaoEmMinutos(): int;
}