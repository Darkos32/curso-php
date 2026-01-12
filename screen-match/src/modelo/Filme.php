<?php

class Filme{
    public string $nome;
    public int $anoLancamento;
    public  array $notas = [];
    public string $genero;
    
    function avalia(float $nota):void{
        $this->notas[] =$nota;
        
    }
    function media():float{
        return array_sum($this->notas) / count($this->notas);
    }
}