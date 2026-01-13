<?php

abstract class Titulo implements Avaliavel
{
    protected array $notas;

    public function __construct(
        public readonly string $nome,
        public readonly int $anoLancamento,
        public readonly Genero $genero,
    ) {
        $this->notas = [];
    }
    #[\Override]
    public function avalia(float $nota): void
    {
        $this->notas[] = $nota;

    }
    #[\Override]
    public function media(): float
    {
        return array_sum($this->notas) / count($this->notas);
    }
    abstract  function duracaoEmMinutos(): int;
}