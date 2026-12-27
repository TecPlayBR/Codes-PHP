<?php
//Array e Função Count
$ArrayList = ['H', '','e','','l','','l','','o'];
//Chamando String dentro de /*for($i = 0; $i < count($ArrayList); $i++){} */
$string = '';
for($i = 0; $i < count($ArrayList); $i++){
    $string .= $ArrayList[$i]; // Correção: usando .= para concatenar a string
}
echo $string;
?>