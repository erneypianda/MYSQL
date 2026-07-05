<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>INSERT - Guardar usuario</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1a1a2e;
            color: white;
            padding: 30px;
            max-width: 600px;
            margin: 0 auto;
        }
        h1 { color: #f1c40f; }
        h2 { color: #4ecca3; margin-top: 30px; }
        .card {
            background: #16213e;
            border-radius: 10px;
            padding: 20px;
            margin: 15px 0;
            border-left: 4px solid #e94560;
        }
        .exito {
            background: rgba(78,204,163,0.1);
            border: 1px solid #4ecca3;
            padding: 15px;
            border-radius: 8px;
            color: #4ecca3;
            margin: 10px 0;
        }
        .error {
            background: rgba(233,69,96,0.1);
            border: 1px solid #e94560;
            padding: 15px;
            border-radius: 8px;
            color: #e94560;
            margin: 10px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background: #0f3460;
            padding: 10px;
            text-align: left;
            color: #4ecca3;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #333;
            color: #dfe6e9;
        }
    </style>
</head>
<body>

<h1>💾 INSERT en MySQL</h1>

<?php

require "conexion.php";
// Ahora $conexion está disponible

$nombre   = "Jefferson";
$email    = "jefferson@gmail.com";
$password = "php123";


$sql = "INSERT INTO usuarios (nombre, email, password) 
        VALUES ('$nombre', '$email', '$password')";


$resultado = mysqli_query($conexion, $sql);

/* 
   PASO 5: VERIFICAR SI FUNCIONÓ
   */
if($resultado) {
    echo "<div class='exito'>✅ Usuario '$nombre' guardado correctamente</div>";
} else {
    echo "<div class='error'>❌ Error: " . mysqli_error($conexion) . "</div>";
}
?>

<!-- 
     INSERTAR VARIOS USUARIOS
     = -->
<h2>Insertar varios usuarios</h2>
<div class="card">

<?php
/* ============================================
   ARRAY CON VARIOS USUARIOS
   Recorremos el array e insertamos cada uno
   ============================================ */
$usuarios = [
    ["nombre" => "Lara",  "email" => "lara@gmail.com",  "password" => "lara123"],
    ["nombre" => "Juan",  "email" => "juan@gmail.com",  "password" => "juan456"],
    ["nombre" => "Ana",   "email" => "ana@gmail.com",   "password" => "ana789"],
];

foreach($usuarios as $usuario) {
    // La consulta cambia con cada usuario del array
    $sql = "INSERT INTO usuarios (nombre, email, password) 
            VALUES ('$usuario[nombre]', '$usuario[email]', '$usuario[password]')";

    $resultado = mysqli_query($conexion, $sql);

    if($resultado) {
        echo "<div class='exito'>✅ " . $usuario["nombre"] . " guardado</div>";
    } else {
        echo "<div class='error'>❌ Error con " . $usuario["nombre"] . ": " . mysqli_error($conexion) . "</div>";
    }
}
?>

</div>

<!-- ============================================
     LEER LOS DATOS INSERTADOS
     Para verificar que se guardaron
     ============================================ -->
<h2>Verificar lo que hay en la tabla</h2>
<div class="card">

<?php
/* ============================================
   SELECT = Leer datos de MySQL
   * = Todos los campos
   FROM usuarios = De la tabla usuarios
   ============================================ */
$sqlLeer = "SELECT * FROM usuarios";
$filas = mysqli_query($conexion, $sqlLeer);
?>

<table>
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Password</th>
    </tr>

    <?php while($fila = mysqli_fetch_assoc($filas)) { ?>
        <tr>
            <td><?php echo $fila["id"]; ?></td>
            <td><?php echo $fila["nombre"]; ?></td>
            <td><?php echo $fila["email"]; ?></td>
            <td><?php echo $fila["password"]; ?></td>
        </tr>z
    <?php } ?>
</table>

</div>

<?php
// Cerrar la conexión cuando terminas
mysqli_close($conexion);
?>

</body>
</html>