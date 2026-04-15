<?php 

$num1 = array(10,20,30,40);
$num2 = array(50,60,70,80);

($num1);
($num2);

for ($i = 0; $i < count($num1); $i++) { 
    $soma[$i] = $num1[$i] + $num2[$i];
}

for ($i = 0; $i < sizeof($num2); $i++) { 
    echo $soma[$i] . "<BR>";
}