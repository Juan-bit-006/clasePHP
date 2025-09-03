<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Condicionales</h1>

    <?php
     $nombre=$_GET["nombre"];

     if(!isset($nombre)){
        echo "No se han pasado variables por URL";
     }else{
        echo "Nombre:   $nombre"; 
     }
    ?>
    
</body>
</html>