<?php
namespace src\calculos;
use src\modelo\Titulo;
class CalculadoraMaratona{
    private int $duracaoMaratona;
    public function __construct(){
        $this->duracaoMaratona = 0;
    }
    public function inclui(Titulo $titulo):void{
        $this->duracaoMaratona += $titulo->duracaoEmMinutos();
    }
    public function getDuracaoMaratona():int{
        return $this->duracaoMaratona;
    }
}