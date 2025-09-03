<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>variables</h1>

    <?php
    $texto="tienda";
    $numero=724;
    echo $texto;

    //concatenar
    echo "<h3>".$texto." ".$numero."</h3>";
    $descripcion="<p> En $texto $numero encuentras los mejores productos </p> ";
    echo $descripcion.= "todos los dias";

    ?>
    <h2>Obtener variables por URL</h2>

    <?php

    echo "nombre: ".$_GET["nombre"]."<br>";
    echo "edad: ".$_GET["edad"];

    ?>
    
</body>
</html>