<?php
//Código PHP

//Criando a variável
$helloWorld = "Hello world!";
$olaMundo = "Olá Mundo!";

//Chamando a variável
echo $helloWorld;
echo '<br>';
echo $olaMundo;
echo '<br>';

//Array e Função Count
$ArrayList = ['H', '-','e','-','l','-','l','-','o'];
//Chamando String dentro de /*for($i = 0; $i < count($ArrayList); $i++){} */
$string = '';
for($i = 0; $i < count($ArrayList); $i++){
    if($ArrayList[$i] == '-'){
        continue;
    }
    $string .= $ArrayList[$i]; // Correção: usando .= para concatenar a string
}
echo $string;
?>