<?php
require "conexion.php";

echo "<h2>Ejercicio 3: Control de IDs y Filas Afectadas</h2>";

// PASO A: Insertamos un usuario temporal para ver su ID autoincremental
$sql_temp = "INSERT INTO usuarios (nombre, email, password) VALUES ('Temporal', 'temp@test.com', '123')";
mysqli_query($conexion, $sql_temp);



// Obtenemos el ID exacto que MySQL le asignó en esta ejecución
$id_generado = mysqli_insert_id($conexion);
echo "<p>➕ Se ha creado un usuario temporal. MySQL le asignó automáticamente el <b>ID: $id_generado</b></p>";



// PASO B: Modificamos ese usuario usando el ID que acabamos de capturar
$sql_update = "UPDATE usuarios SET nombre = 'Temporal Modificado' WHERE id = $id_generado";
mysqli_query($conexion, $sql_update);



// Medimos cuántas filas cambiaron en la base de datos con esa orden
$cambios = mysqli_affected_rows($conexion);
echo "<p>🔄 Operación UPDATE realizada. Filas modificadas reales: <b>$cambios</b></p>";


   
// PASO C: Limpiamos la base de datos borrando el registro de prueba para no acumular basura
$sql_delete = "DELETE FROM usuarios WHERE id = $id_generado";
mysqli_query($conexion, $sql_delete);
    


$borrados = mysqli_affected_rows($conexion);
echo "<p>🗑️ Operación DELETE realizada para limpiar el ID $id_generado. Filas eliminadas: <b>$borrados</b></p>";

mysqli_close($conexion);
?>