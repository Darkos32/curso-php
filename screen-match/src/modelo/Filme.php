<?php
namespace src\modelo;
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
    #[\Override]
    public function duracaoEmMinutos(): int{
        return $this->duracaoEmMinutos;
    }
}