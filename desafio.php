<?php

 

$idade = 10;

$ehAniversario = true; // 'true' significa que é aniversário

$valorIngresso = 50;

 

// Verificando a idade para meia entrada

if ($idade < 12) {

    $valorIngresso = 50 / 2;

}

 

// Aplicando desconto de aniversário

if ($ehAniversario == true) {

    $valorIngresso = $valorIngresso - 10;

}

 

echo "O valor final do ingresso é: R$ " . $valorIngresso;

 

?>


