<?php

echo "RESPOSTA 1 -------------------------\n";

for($i = 0; $i<=100;$i++){
    if($i%2 ==1){
        echo $i . "\n";
    }
}

echo "RESPOSTA 2 -------------------------\n";
$altura = $argv[1];
$peso = $argv[2];
$imc = $peso/($altura*$altura);
echo "O IMC é $imc\n";

echo "RESPOSTA 3 -------------------------\n";
$hora = $argv[3];

if ($hora>=6 &&$hora<12){
    echo "Bom dia!";
}else if($hora>=12 && $hora<=18){
    echo "Boa tarde!"; 
}else{
    echo "Boa Noite";
}