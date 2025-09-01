<!-- 4) Faça um documento HTML que permita ao usuário digitar a base maior, a base menor e a altura de um trapézio. 
Em seguida, Faça um script PHP que receba os dados submetidos pelo documento HTML anterior, calcula e exiba sua área; -->

<?php
$bMaior = 0;
$bMenor = 0;
$altura = 0;
$area = 0;

$bMaior = $_REQUEST['bMaior'];
$bMenor = $_REQUEST['bMenor'];
$altura = $_REQUEST['altura'];

$area = (($bMaior + $bMenor)/2)*$altura;
echo "A área do trapézio é: $area";

?>