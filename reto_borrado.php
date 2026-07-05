<?php
require "conexion.php";

echo "<p> EJERCICIO DE BORRAR UN HEROE </p>";
 $id_borrar = 1 ;

 $sql_buscar = "SELECT * FROM heroes WHERE id = $id_borrar ";
 $resultado =  mysqli_query($conexion ,$sql_buscar);
 
 $heroes_encontrados = mysqli_num_rows($resultado);

 if($heroes_encontrados >0){
    echo "<p style = 'color:green;'> Se han encontrado un heroe procederemos aeliminarlo </p>";
     $sql_delete = "DELETE FROM heroes WHERE id = $id_borrar";
      mysqli_query($conexion,$sql_delete);

      echo "<p> Se hga eliminado con exito el  heroe con id $id_borrar </p>";

 } else {
    echo "<p style = 'color:red;'> no se ha encontrado ningun id de heroe </p>";
    
 }

 mysqli_close($conexion);


?>