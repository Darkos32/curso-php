<?php
function exibeMensagemLancamento(int $ano):void
{
if ($ano > 2022) {
echo "Esse Filme é lançamento\n";
} else if ($ano > 2020 && $ano <= 2022) { echo "Esse Filme ainda é novo\n" ; } else { echo "Esse filme é antigo\n" ; } }
    function incluidoNoPlano (bool $planoPrime, int $anoLancamento): bool{ return $planoPrime || $anoLancamento<2020 ; }