<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
        /*
         *  Ejercicio 1) Escribe un programa en PHP que calcule el perímetro de un 
         * círculo ( ) y su área (  ), declare una variable y asígnale el valor del 
         * radio y una constante para .
         */
            // Defino constantes
            define("PI",3.1416);
            // Declaro variable 
            $radio = 20;
            $perimetro = PI * 2 * $radio;
            $area = PI * $radio * $radio;
            echo "El perimetro es " . $perimetro ;
            echo "<br>El area es: " . $area;

        ?>
    </body>
</html>
