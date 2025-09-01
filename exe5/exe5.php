<!-- Exercícios
• Uma agência bancária possui dois tipos de investimentos, conforme o quadro a seguir.
Faça um script PHP que receba o tipo de investimento e o seu valor a partir de um
formulário HTML, calculando em seguida seu valor corrigido, de acordo com o tipo de investimento.

tipo            Descrição                Rendimento mensal
1               Poupança                        3%
2           Fundos de renda fixa                4% -->

<?php

$valor = $_REQUEST['valor'];
$tipo = $_REQUEST['tipo'];

$invest = 0;
$poupanca = 1.03;
$rendaFixa = 1.04;

if($tipo == 1 || $tipo == 2){ 
    if($tipo == 1){
        $invest = $valor * $poupanca;
        echo "O investimento foi de $valor e seu valor corrigido $invest";
    }else{
        $invest = $valor * $rendaFixa;
        echo "O investimento foi de $valor e seu valor corrigido $invest";
    }
}else{
    echo "Digite um valor valido!";
}
?>