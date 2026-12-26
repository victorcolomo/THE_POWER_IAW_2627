<!DOCTYPE html>
<!--
Crear un array asociativo de 5 elementos en el que la clave es el nombre de un alumno y el valor la nota de un examen.
I) Muestra el número de elementos del vector, y su contenido
II) Muestra la media de las notas
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
            // Declaramos vector
            $alumnos = [
                "Ana" => 5 ,
                "Juan" => 7 ,
                "Pepe" => 10 ,
                "Luis" => 2 ,
                "Carlos" => 6 
            ];
            // Mostrar el numoer de elementos
            echo "<b>Número de alumnos " . count($alumnos) . "</b><br>";
            // Variable para ir sumando las notas de todos los alumnos
            $sumaNotas = 0;
            // Recorremos el vector
            echo "<ul>";
            foreach ($alumnos as $nombre => $nota) {
                echo "<li>"  .  $nombre . " : " . $nota . "</li>";
                //$sumaNotas = $sumaNotas + $nota;
                $sumaNotas += $nota;
            }
            echo "</ul>";
            $media = $sumaNotas / count($alumnos);
            echo "Media de las notas " . $media;

        ?>
    </body>
</html>
