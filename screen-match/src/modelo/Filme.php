<?php

class Filme
{
    private array $notas;

    public function __construct(
        private string $nome,
        private int $anoLancamento,
        private string $genero,
    ) {
        $this->notas = [];
    }
    public function avalia(float $nota): void
    {
        $this->notas[] = $nota;

    }
    public function media(): float
    {
        return array_sum($this->notas) / count($this->notas);
    }
}