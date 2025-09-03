<h1>Ciclos</h1>
<hr>
<h2>Ciclo While</h2>

<?php
$i=1;
while($i<5){
    echo $i."<br>";
    $i++;
}
?>
<hr>
<h2>Ciclo For</h2>

<?php
for($i=0;$i<=5;$i++){
    echo $i."<br>";
}
?>
<hr>
<h2>Ciclo Foreach</h2>

<?php
$animales=array("gato","perro","caballo");
foreach($animales as $animal){
    echo $animal."<br>";
}

//array asociativo
echo "<h3>Foreach con array asociativo </h3>";
$persona=[
    "nombre"=>"Ana",
    "edad"=>27,
    "ciudad"=>"cali"
];

foreach($persona as $clave =>$valor)
    echo $clave." : ".$valor."<br>";

?>