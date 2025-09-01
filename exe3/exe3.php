<!-- 3) Um funcionário recebe um salário fixo mais 4% de comissão sobre as vendas. Faça uma aplicação Web, seguindo os seguintes requisitos:

– Faça um documento HTML que permita ao usuário digitar o salário fixo de um funcionário e o valor total apurado em vendas;

- Faça um script PHP que receba os dados submetidos pelo documento HTML anterior. O script deverá calcular e
mostrar a comissão e o salário final do funcionário”; -->

<?php
$salarioInicial = $_REQUEST['salario'];
$vendas = $_REQUEST['vendas'];

$comissao = $vendas * 0.04;
$salarioFinal = $salarioInicial + $comissao;

echo "Salário fixo de: $salarioInicial <br> Comissão de: $comissao <br> Salario final: $salarioFinal";

?>