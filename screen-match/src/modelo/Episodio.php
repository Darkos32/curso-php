<?php
namespace src\modelo;
use src\modelo\traits\Avaliavel as AvaliavelTrait;
class Episodio implements Avaliavel{
    use AvaliavelTrait;
    public function __construct(
        public readonly string $nome,
        public readonly int $numero,
        public readonly Serie $serie
    ){
        
    }
   
}