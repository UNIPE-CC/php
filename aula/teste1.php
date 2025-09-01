<?php

$nome = $_POST['nome'];
$idade = $_POST['idade'];

if($idade >= 18){
    echo "Olá, $nome. Bem vindo!";
}else{
    echo "Oi $nome. Xau";
}

// echo "Nome: $nome <br>";
// echo "Idade: $idade <br>";

?>