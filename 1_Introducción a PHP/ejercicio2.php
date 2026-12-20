<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Tirada de dados</title>
        <style>
            #suma{
                color: red;
            }
        </style>

    </head>
    <body>
        
        <?php
            // Generar aleatorio
            $tirada1 = rand(1, 6);
            $tirada2 = rand(1, 6);
        ?>
        
        <img src="imagenes/dado<?php echo $tirada1?>.png" width="100px">
        <img src="imagenes/dado<?php echo $tirada2?>.png" width="100px">
        
        <div id="suma">
        <?php
            echo "<br>La suma de la tirada es " . $tirada1 + $tirada2;
        ?>
        <div>

    </body>
</html>
