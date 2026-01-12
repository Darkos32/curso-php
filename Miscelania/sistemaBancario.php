<?php
$usuario = ["titular"=>"Jorge Oliveira","saldo"=>1000];
do{
    
    
    echo "1. Consultar saldo atual\n2. Sacar valor\n3. Depositar valor\n4. Sair\n";
    $input = (int) fgets(STDIN);
    if($input ==4){
        break;
    }
    switch($input){
        case 1:
            echo "*****************\nTitular:$usuario[titular]\nSaldo Atual: $usuario[saldo]\n*****************\n";
            break;
        case 2:
            echo "Quanto deseja sacar?\n";
            $saque = (int)fgets(STDIN);
            
            if($saque>$usuario["saldo"]){
                
                echo "Saldo insuficiente\n";
            }
            else{
                $usuario["saldo"] -= $saque;
            }
            break;
        case 3:
            echo"Quanto deseja depositar?\n";
            $deposito = (int)fgets(STDIN);
            $usuario["saldo"]+=$deposito;
            break;
    }
}while(true);

echo "teste"