<!DOCTYPE html>
<!--
Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHPWebPage.php to edit this template
-->
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
        <style>
            th, td {
                border: 2px solid black;
            }
            table{
                border-collapse: collapse;
            }
        </style>
    </head>
    <body>
        <?php
            $nombre = "Fulanito";
            $edad = 16;
            if($edad >= 18){
                $observaciones = "Mayor de edad";
            }else{
                $observaciones = "Menor de edad";
            }
        ?>
        <table>
            <tr>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Observaciones</th>
            </tr>
            <tr>
                <td><?php echo $nombre ?></td>
                <td><?= $edad ?></td>
                <td><?= $observaciones ?></td>
            </tr>
        </table>
    </body>
</html>
