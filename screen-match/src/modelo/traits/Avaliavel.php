<?php

namespace src\modelo\traits;
use src\exceptions\NotaInvalidaException;
trait Avaliavel{
    protected array $notas= [];
    public function avalia(float $nota): void
    {
        if ($nota<0 || $nota>10){
            throw new NotaInvalidaException();
        }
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