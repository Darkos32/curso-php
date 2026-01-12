<?php
function operacoes(int $n1,int $n2, string $operador){
    switch ($operador) {
        case "+":
            return $n1 + $n2;
        case "-":
            return $n1 - $n2;
        case "*":
            return $n1 * $n2;
        case "/":
            return $n1 / $n2;

    }
}

function imc(float $altura, float $peso):float{
    return $peso / ($altura * $altura);
}
function converteParaFarenheights(float $temperaturaCelsuius): float{
    return($temperaturaCelsuius / 5) * 9 + 32;
}
echo "RESPOSTA 1 -------------------------------------\n";
$n1 = $argv[1];
$n2 = $argv[2];
$operador = $argv[3];
$resultado = operacoes($n1, $n2, $operador);
echo "O resultado é $resultado\n";


echo "RESPOSTA 2 -------------------------\n";
$altura = $argv[4];
$peso = $argv[5];
$imc = imc($altura,$peso);
echo "O IMC é $imc\n";
echo "RESPOSTA 3 -------------------------\n";
$temperaturaCelsuius = $argv[6];
$temperaturaF = converteParaFarenheights($temperaturaCelsuius);
echo "$temperaturaCelsuius graus celsius equivalem a $temperaturaF graus F\n";