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
            $N = 4;
            echo "<h1>CON BUCLE FOR</h1>";
            for($i=1; $i <= $N ; $i++){
                echo $i . "<br>";
            }
            
            echo "<h1>CON BUCLE WHILE</h1>";
            $i=1;
            while($i <= $N){
                echo $i . "<br>";
                $i++;
            }
            
            echo "<h1>CON BUCLE DO...WHILE</h1>";
            $i=1;
            do{
                echo $i . "<br>";
                $i++;
            }while($i <= $N);
            
        ?>
    </body>
</html>
