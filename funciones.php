<h1>Funciones</h1>

<?php
function saludar($nombre){
    echo "buenas noches $nombre"."<br>";
}

function sumar($a,$b){
    return $a+$b;
}

saludar("Juan");
echo "La suma es: ".sumar(4,5);

?>