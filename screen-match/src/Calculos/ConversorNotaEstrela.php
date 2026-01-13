<?php

class  ConversorNotaEstrela{
    public function converte(Avaliavel $avaliavel): float{
        return round($avaliavel->media()) / 2;
    }
}