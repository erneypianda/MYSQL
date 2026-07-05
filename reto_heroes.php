<?php 
 require "conexion.php";
 echo "<p>Ejercicio de cambio de heroe</p>";
 
$nombre = "axe" ;
$rol = "ninguno";

$sql_insert = "INSERT INTO heroes ( nombre ,rol )

VALUES( 'axe' ,'ninguno')";
mysqli_query($conexion , $sql_insert);

$id_capt = mysqli_insert_id($conexion);
echo "<p> Id generado para el heroe axe </p>";

$sql_update = "UPDATE heroes SET rol  = 'Iniciador/Tanque' WHERE id = $id_capt";

mysqli_query($conexion ,$sql_update);

$sql_rows = mysqli_affected_rows($conexion);
echo "<p> Filas modificadas total $sql_rows </p>";

if($sql_rows>0){
    echo "<p style= 'color:green;'>Se ha actualizado la base de datos con exito</p>";
    
} else {
    echo "<p style = 'color:red;'> no se ha actualizado la base de datos</p>";

}

$sql_buscar =  "SELECT * FROM heroes WHERE id = $id_capt";
$resultado_Buscar = mysqli_query($conexion , $sql_buscar);

$heroe = mysqli_fetch_assoc($resultado_Buscar);

echo "<p>🎭 <b>Héroe:</b> " . $heroe['nombre'] . " | ⚔️ <b>Nuevo Rol:</b> " . $heroe['rol'] . "</p>";

mysqli_close($conexion);
?>