<?php
require "conexion.php";

echo "<h2>Ejercicio 2: Validación de Duplicados y Login</h2>";

$email_a_buscar = "erney@gmail.com";
$password_login = "dota2026"; // La contraseña que escribe el usuario al entrar

// PASO A: Verificar si el correo ya existe en el sistema
$sql_buscar = "SELECT * FROM usuarios WHERE email = '$email_a_buscar'";
$resultado_busqueda = mysqli_query($conexion, $sql_buscar);

// Contamos cuántos usuarios encontramos con ese correo
$cantidad_usuarios = mysqli_num_rows($resultado_busqueda);

if ($cantidad_usuarios > 0) {
    echo "<p>ℹ️ El correo '$email_a_buscar' ya existe. Procedemos a simular el Login...</p>";
    
    // PASO B: Extraemos los datos de ese usuario para validar su contraseña
    $usuario_encontrado = mysqli_fetch_assoc($resultado_busqueda);
    $password_guardada_bd = $usuario_encontrado['password'];
    
    // Comparamos el texto plano contra el hash encriptado de la BD
    if (password_verify($password_login, $password_guardada_bd)) {
        echo "<p style='color:green;'>🔓 ¡Login correcto! Bienvenido de nuevo, " . $usuario_encontrado['nombre'] . ".</p>";
    } else {
        echo "<p style='color:red;'>🔒 Contraseña incorrecta. Acceso denegado.</p>";
    }
    
} else {
    echo "<p style='color:orange;'>⚠️ El usuario no existe. Deberías registrarlo primero en el Ejercicio 1.</p>";
}

mysqli_close($conexion);
?>