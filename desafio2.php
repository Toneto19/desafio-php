<?php
$peso = 80;     // peso em kg
$altura = 1.70; // altura em metros
 
$imc = $peso / ($altura * $altura);
 
if ($imc < 25) {
    echo "Peso Normal";
} else {
    echo "Acima do Peso";
}
?>