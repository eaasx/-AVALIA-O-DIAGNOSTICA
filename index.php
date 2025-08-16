<?php
// QUESTÃO 01
echo "QUESTÃO 01\n<br>";
$temp1 = 26;
$temp2 = 32;
$temp3 = 14;
$temp4 = 25;
$temp5 = 31;

$temps = [$temp1, $temp2, $temp3, $temp4, $temp5];
$soma = 0;

foreach ($temps as $t) {
    echo "Temperatura: $t graus<br>";
    if ($t > 30) {
        echo "Alerta: temperatura alta!<br>";
    } else if ($t < 15) {
        echo "Alerta: temperatura baixa!<br>";
    } else {
        echo "Temperatura normal. <br>";
    }
    $soma += $t;
}
$media = $soma / 5;
echo "Média: $media<br><br>";


// QUESTÃO 02
$numero = 3;
echo "QUESTÃO 02<br>";
for ($i = 1; $i <= 10; $i++) {
    $resultado = $numero * $i;
    if ($resultado % 2 == 0) {
        echo "$numero x $i = $resultado (Par)<br>";
    } else {
        echo "$numero x $i = $resultado (Ímpar)<br>";
    }
}
echo "<br>";


// QUESTÃO 03
$produto1 = 40;
$produto2 = 30;
$produto3 = 60;
$produto4 = 40;
$produto5 = 35;

$total = $produto1 + $produto2 + $produto3 + $produto4 + $produto5;
echo "QUESTÃO 03<br>";
echo "Total: $total<br>";
if ($total > 200) {
    $final = $total - ($total * 0.1);
    echo "Com desconto: $final<br>";
}
echo "<br>";


// QUESTÃO 04
echo "QUESTÃO 04<br>";
$idade1 = 10;
$idade2 = 15;
$idade3 = 25;
$idade4 = 62;
$idade5 = 45;
$idades = [$idade1, $idade2, $idade3, $idade4, $idade5];
$crianca = 0;
 $adolescente = 0;
  $adulto = 0;
  $idoso = 0;
foreach ($idades as $idade) {
    echo "Idade: $idade -> ";
    if ($idade < 13) {
        echo "Criança<br>";
        $crianca++;
    } elseif ($idade <= 19) {
        echo "Adolescente<br>";
        $adolescente++;
    } elseif ($idade <= 59) {
        echo "Adulto<br>";
        $adulto++;
    } else {
        echo "Idoso<br>";
        $idoso++;
    }
}
echo "Crianças: $crianca<br>";
echo "Adolescentes: $adolescente<br>";
echo "Adultos: $adulto<br>";
echo "Idosos: $idoso<br>";
