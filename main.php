<?php
function calculardesconto($valor, $desconto = 10) {
    $valorfinal = $valor - ($valor * $desconto / 100);
    return $valorfinal;
}
$resultado = calculardesconto(100);
echo "Valor Final: $resultado\n";
$resultado = calculardesconto(100, 20);
echo("valor final: $resultado\n");
