<!-- 1) O preço, ao consumidor, de um carro novo é a soma do custo de fábrica com a porcentagem do distribuidor e com os impostos, 
ambos aplicados ao custo de fábrica. As porcentagens encontram-se na tabela a seguir. 
Faça um script PHP receba o custo de fábrica de um carro a partir de um formulário HTML e mostre o preço ao consumidor.

Custo de Fábrica                    % do Distribuidor           % dos imposto
Até R$ 39.999,99                        5                           isento
Entre R$ 40.000,00 e R$ 69.999,99       10                            15
Acima de R$ 69.999,00                   15                            20 -->

<?php


$dist1 = 5;
$dist2 = 10;
$dist3 = 15;

$imposto1 = 0;
$imposto2 = 15;
$imposto3 = 20;

$preco = $_REQUEST['valor'];
$precoFinal = 0;

if($preco < 40000){
    $precoFinal = ($preco * ($dist1+$imposto1) / 100)+$preco;
    echo "Valor de custo: $preco e preço final: $precoFinal";
}else if($preco < 70000){
    $precoFinal = ($preco * ($dist2+$imposto2)/100)+$preco; 
    echo "Valor de custo: $preco e preço final: $precoFinal";
}else{
    $precoFinal = ($preco * ($dist3+$imposto3)/100)+$preco;
    echo "Valor de custo: $preco e preço final: $precoFinal";
}


?>