<?php

class Filme{
    private string $nome;
    private int $anoLancamento;
    private  array $notas = [];
    private string $genero;
    
    public function avalia(float $nota):void{
        $this->notas[] =$nota;
        
    }
    public function media():float{
        return array_sum($this->notas) / count($this->notas);
    }
}