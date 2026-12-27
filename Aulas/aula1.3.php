<?php
    //Estrutura de Decisão

    $escolha = 1; //Aqui é sua variável de escolha os números de 1 a 3 vai ativar a escolha ja outros valores vai ser default

    switch($escolha){

        case 1:
            echo "Está no caso 1";
        break;

        case 2:
            echo "Está no caso 2";
        break;

        case 3:
            echo "Está no caso 3";
        break;

        default : //Caso não exista escolha
            echo "Caso inválido";
    }

?>