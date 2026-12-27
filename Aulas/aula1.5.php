<?php
    //Estrutura de Repetição While com Impar ou Par
    $a = 0;
    
    //Sempre atribuir a variável do While antes pois ele é diferente do 'FOR'
    while($a <= 10){
        if($a%2 == 0){ //use == para dizer que é igual dentro do PHP como se JAVA fosse
            echo $a;
        }

        $a ++; //Se quiser mostrar o valor de dois em dois use o seguinte $a+=2;
    }

?>