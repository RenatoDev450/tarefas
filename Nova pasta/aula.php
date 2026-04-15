<?php 

$idade = array();
$idade[0] = 10;


$indiceTeste = array();
$indiceTeste[3] = 5;

$salario = array();
$salario[] = 1500.50;
$salario[] = 1500.60;
$salario[] = 1500.70;
$salario[] = 1500.80;

$valor = array(10,20,30,40);
$nome = array("ma", "jo", "pe", "pa");

echo ($valor[0] . "<br>");
echo ($nome[3] . "<br>");
echo ($salario[2] . "<br>");

var_dump($valor);
echo("<br>");
var_dump($nome);
echo("<br>");
var_dump($idade);
echo("<br>");
var_dump($salario);

?>