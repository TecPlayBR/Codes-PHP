<?php

//2 ARRAYS PARA VERIFICAR OS NÚMEROS EM COMUM.

$array_0 = array('a','b','c','d','e');
$array_1 = array('ab','o','+o','b','e');

//Rodar dois looping para verificar se existe em um e no outro
//$contador = 0; USADO PARA VERIFICAR QUANTAS VERZES O ECHO É LISTADO
$em_comum = [];
for($i = 0; $i < count($array_0); $i++){
    for($n = 0; $n < count ($array_1); $n++){
        //Usar === para que uma string não seja comparada com número se não a mesma é true em caso do uso de ==
        if($array_0[$i] === $array_1[$n]){
            //NÚMERO EM COMUM
            $em_comum[] = $array_0[$i];
        }
        
        //echo 'Aqui!';
        //echo $contador++;
    }
}

foreach ($em_comum as $key => $value){
    echo $value;
    echo '<br>';
}

?>
