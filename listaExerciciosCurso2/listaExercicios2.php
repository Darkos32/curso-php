<?php

$array = [1, 5, 3, 4, 6];
sort($array, SORT_DESC);
$array = array_reverse($array);
$string = "Vinicius Dias,1997,Programador";
$sarray = explode(",",$string);

echo "RESPOSTA 1 ------------------------\n$array[0]\n$array[1]\n\n$array[2]\n";
echo "RESPOSTA 2 ------------------------\n$sarray[0]\n$sarray[1]\n$sarray[2]\n";
sort($sarray);
echo "RESPOSTA 1 ------------------------\n$sarray[0]\n$sarray[1]\n$sarray[2]\n";