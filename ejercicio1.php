<?php
// 1. Traemos el puente de conexión
require "conexion.php";

echo "<h2>Ejercicio 1: Registro de Usuario Seguro</h2>";

// Simulamos datos que vendrían de un formulario ($_POST)
// Usamos trim() para borrar espacios accidentales en blanco
$nombre_sucio   = "   Erney   ";
$email_sucio    = "   erney@gmail.com   ";
$password_plana = "dota2026"; 

// 2. Limpieza y validación de datos
$nombre = trim($nombre_sucio);
$email  = trim($email_sucio);

if (empty($nombre) || empty($email) || empty($password_plana)) {
    die("<p style='color:red;'>❌ Error: Todos los campos son obligatorios.</p>");
}

// 3. Seguridad: Evitar Inyección SQL y Encriptar contraseña
$nombre_seguro = mysqli_real_escape_string($conexion, $nombre);
$email_seguro  = mysqli_real_escape_string($conexion, $email);
$password_hash = password_hash($password_plana, PASSWORD_DEFAULT);

// 4. Preparar e insertar la orden SQL
$sql = "INSERT INTO usuarios (nombre, email, password) 
        VALUES ('$nombre_seguro', '$email_seguro', '$password_hash')";

$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    echo "<p style='color:green;'>✅ Usuario '$nombre_seguro' registrado con contraseña encriptada de forma segura.</p>";
} else {
    echo "<p style='color:red;'>❌ Error en la consulta: " . mysqli_error($conexion) . "</p>";
}

// 5. Cerramos la conexión al terminar
mysqli_close($conexion);
?>