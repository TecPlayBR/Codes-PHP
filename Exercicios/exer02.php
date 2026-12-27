<?php

//Verifica se tem mais de 5 letras!
//Se é número
// Se possui 0

//Função isset = Verifica se existe = Variável ter valor ou ser criada.
if(isset($_POST['acao'])){
 $nome = $_POST['nome'];
 $numero = $_POST['numero'];
 $email = $_POST['email'];
    if(strlen($nome) >= 5){
        echo 'Nosso nome tem mais ou igual a 5 letras!';
        echo '<br>';
}

if(is_numeric($numero)){
    echo 'É número!';
    echo '<br>';
}

if(strstr($email, '@') != ''){
    echo 'Possui e-mail';
    echo '<br>';
    if(strstr($email, 'gmail') != ''){
        echo 'Seu usuário é gmail';
        echo '<br>';    
        }
    }
}

?>

<form method="post">
    <input type="text" name="nome">
    <input type="text" name="numero">
    <input type="text" name="email">
    <input type="submit" name="acao">
</form>
