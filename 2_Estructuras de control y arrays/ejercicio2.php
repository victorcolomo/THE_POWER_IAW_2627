<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
            $aleatorio = random_int(1, 5);
            
            switch ($aleatorio){
                case 1:
                    $valor = "uno";
                    break;
                case 2:
                    $valor = "dos";
                    break;
                case 3:
                    $valor = "tres";
                    break;
                case 4:
                    $valor = "cuatro";
                    break;
                case 5:
                    $valor = "cinco";
                    break;
            }  
            echo $aleatorio . " - " . $valor;
        ?>
    </body>
</html>
