<!-- 2) Crie um documento HTML que permita ao usuário digitar o nome de um aluno e suas duas notas na disciplina de Programação; 

Faça um script PHP que receba os dados submetidos a partir do documento HTML anterior, calcula a média do aluno e exiba a seguinte 
mensagem: “O aluno XXXXX ficou com XX,X de média”; -->

<?php
$nome = $_REQUEST['nome'];
$nota1 = $_REQUEST['nota1'];
$nota2 = $_REQUEST['nota2'];

$media = ($nota1+$nota2)/2;
echo "O aluno $nome ficou com $media de média";


?>