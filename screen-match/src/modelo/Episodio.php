<?php

class Episodio implements Avaliavel{
    use ComAvalicao;
    public function __construct(
        public readonly string $nome,
        public readonly int $numero,
        public readonly Serie $serie
    ){
        
    }
   
}