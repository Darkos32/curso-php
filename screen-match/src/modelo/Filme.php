<?php

class Filme extends Titulo
{

    public function __construct(
        public readonly int $duracaoEmMinutos,
        string $nome,
        int $anoLancamento,
        Genero $genero,
        
    ) {
        parent::__construct($nome, $anoLancamento, $genero);
    }
    public function avalia(float $nota): void
    {
        $this->notas[] = $nota;

    }
    public function media(): float
    {
        return array_sum($this->notas) / count($this->notas);
    }
    #[\Override]
    public function duracaoEmMinutos(): int{
        return $this->duracaoEmMinutos;
    }
}