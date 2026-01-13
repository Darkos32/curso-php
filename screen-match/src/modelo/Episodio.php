<?php

class Episodio{
    public function __construct(
        public readonly string $nome,
        public readonly int $numero,
        public readonly Serie $serie
    ){
        
    }
}