<?php
$valorMetro = $argv[1];
$valorCentimetros = $valorMetro*100;
$ano = $argv[2];
$temperaturaCelsuius = $argv[3];
$temperaturaF = ($argv[3]/5) * 9 + 32;
echo "Resposta 1: Jorge Oliveira\n";
echo "Resposta 2:" . (1+2+3)/3 . "\n";
echo "Resposta 3: O valor recebido $valorMetro equivale a $valorCentimetros \n";
echo "Resposta 4: ". $ano%400 ==0;
echo "Resposta 5: $temperaturaCelsuius graus c equivalem a $temperaturaF graus F ";