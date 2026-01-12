<?php
$f = fopen(__DIR__ . "/teste.txt","w");
fwrite($f, "PHP é incrível!");
fclose($f);
$f = fopen(__DIR__ . "/teste.txt","r");
echo fgets($f,4096) . "\n";
fclose($f);
var_dump(json_decode('{"nome":"Vinicius","anoNascimento":1997,"profissao":"Dev"}'));