<?php
trait ComAvalicao{
    protected array $notas= [];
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
}