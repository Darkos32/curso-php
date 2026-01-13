<?php
namespace src\calculos;
use src\modelo\Avaliavel;
class  ConversorNotaEstrela{
    public function converte(Avaliavel $avaliavel): float{
        return round($avaliavel->media()) / 2;
    }
}