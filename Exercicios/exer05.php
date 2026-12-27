<?php

//NÚMEROS RANDOMICOS COM ARRAY PARA PREENCHER SEM TER NÚMEROS REPETIDOS.

$array = [];

for ($i = 0; $i < 5; $i++){
    $array[$i] = rand(1,5);
    while(inArrayCustom($i, $array[$i], $array)){
        $array[$i] = rand(1,20);
    }
    
    //VERIFICA SE O PROGRAMA ESTÁ LISTANDO OS NÚMEROS MESMO REPETINDO
    //echo $array[$i];
    //echo '<br>';
}

print_r($array);
function inArrayCustom($indice, $valor, $array){
    for($i = 0; $i < count($array); $i++){
        if($array[$i] == $valor && $i != $indice){
            echo 'Repetiu!<br>';
            return true;
        }
    }

    return false;
}

?>
