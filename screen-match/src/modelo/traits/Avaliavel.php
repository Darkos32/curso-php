<?php

namespace src\modelo\traits;
trait Avaliavel{
    protected array $notas= [];
    public function avalia(float $nota): void
    {
        $this->notas[] = $nota;

    }
    
    public function media(): float
    {
        try{
            return array_sum($this->notas) / count($this->notas);    
        }catch(\DivisionByZeroError $e){

            return 0;
        }
        
    }
}