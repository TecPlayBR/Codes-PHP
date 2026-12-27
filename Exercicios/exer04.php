<?php

//2 ARRAYS PARA VERIFICAR OS NÚMEROS EM COMUM.

$array = array('Amanda','Bryan','Carlos','Diego','Eduarda','Amanda','Diego', 'Alexandre', 'Palmer', 'Amanda');

$arrayRepetido = array();

for($i = 0; $i < count($array); $i++){
    $valorAtual = $array[$i];
    if(!isset($arrayRepetido[$valorAtual])){
        $arrayRepetido[$valorAtual] = 0;
    }else{
        $arrayRepetido[$valorAtual]++;
    }
}

foreach ($arrayRepetido as $key => $value){
    echo $key;
    echo $value;
    echo '<br>';
    //VALIDANDO A LISTAGEM DOS NOMES SE ELES EXISTEM
    //echo $valorAtual;
    //echo '<br>';
}

?>
