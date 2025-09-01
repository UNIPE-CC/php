<!-- • Faça um script PHP que receba os dados submetidos a partir do documento HTML anterior. 
O script deverá informar se o número digitado é positivo ou negativo. -->

<?php
$num = $_POST['numero'];

if($num > 0){
    echo "O valor $num é positio";
}else if($num < 0){
    echo "o valor $num é negativo";
}else{
    echo "O valor é $num";
}

?>