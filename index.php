<?php

echo "<h2>Questão 01</h2>";

$t1 = 10;
$t2 = 17;
$t3 = 24;
$t4 = 34;
$t5 = 29;

echo "<ul>";
echo "<li>Temperatura 1: {$t1} °C - " . ($t1<15 ? "Alerta: temperatura baixa!" : ($t1>30 ? "Alerta: temperatura alta!" : "Temperatura normal.")) . "</li>";
echo "<li>Temperatura 2: {$t2} °C - " . ($t2<15 ? "Alerta: temperatura baixa!" : ($t2>30 ? "Alerta: temperatura alta!" : "Temperatura normal.")) . "</li>";
echo "<li>Temperatura 3: {$t3} °C - " . ($t3<15 ? "Alerta: temperatura baixa!" : ($t3>30 ? "Alerta: temperatura alta!" : "Temperatura normal.")) . "</li>";
echo "<li>Temperatura 4: {$t4} °C - " . ($t4<15 ? "Alerta: temperatura baixa!" : ($t4>30 ? "Alerta: temperatura alta!" : "Temperatura normal.")) . "</li>";
echo "<li>Temperatura 5: {$t5} °C - " . ($t5<15 ? "Alerta: temperatura baixa!" : ($t5>30 ? "Alerta: temperatura alta!" : "Temperatura normal.")) . "</li>";
echo "</ul>";

echo "<p>Média das temperaturas: " . (($t1+$t2+$t3+$t4+$t5)/5) . " °C</p>";

echo "<h2>Questão 02</h2>";

$num = 8;
echo "<ul>";
for($i=1; $i<=10; $i++){
    $res = $num*$i;
    echo "<li>{$num} x {$i} = {$res} - " . ($res%2==0 ? "Par" : "Ímpar") . "</li>";
}
echo "</ul>";

echo "<h2>Questão 03</h2>";

$total = 810.50;
$final = $total - ($total*0.10);

echo "<p>Total da compra: R$ {$total}</p>";
echo "<p>Desconto de 10% aplicado: R$ {$final}</p>";

echo "<h2>Questão 04</h2>";

$p = [
    ["idade"=>8,"cat"=>"Criança"],
    ["idade"=>6,"cat"=>"Criança"],
    ["idade"=>15,"cat"=>"Adolescente"],
    ["idade"=>24,"cat"=>"Adulto"],
    ["idade"=>60,"cat"=>"Idoso"],
    ["idade"=>30,"cat"=>"Adulto"]
];

echo "<ul>";
foreach($p as $x){
    echo "<li>Pessoa: {$x['idade']} anos - {$x['cat']}</li>";
}
echo "</ul>";

echo "<p>Resumo:</p>";
echo "<ul>";
echo "<li>Crianças: 2</li>";
echo "<li>Adolescentes: 1</li>";
echo "<li>Adultos: 2</li>";
echo "<li>Idosos: 1</li>";
echo "</ul>";

?>
