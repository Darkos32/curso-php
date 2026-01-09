<?php
echo "Resposta 1 ---------------------------------------\n";
$array = [1,1,1,2,3];
var_dump(array_unique($array));
echo "Resposta 2 ---------------------------------------\n";
$array = [1,6,8,4,3,5,6,10];
foreach ($array as $nota){
    if ($nota>6){
        echo "Aluno aprovado com nota $nota\n";
    }else{echo "Aluno reprovado com nota $nota\n";}
}
echo "Resposta 3 ---------------------------------------\n";
$array = ["titular" => "Jorge Oliveira","Saldo"=>1000];
echo "Titular: $array[titular]\n Saldo: $array[Saldo] \n";

echo "Resposta 4 ---------------------------------------\n";
$array = ["Jorge","Luis"];
$array[] = "Oliveira";
var_dump($array);