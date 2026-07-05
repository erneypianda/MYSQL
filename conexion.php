<?php
$host = "localhost"; 
$usuario = "root"; 
$password = ""; 
$base = "dota_companion"; 
$id_borrar = 1;


$conexion = mysqli_connect($host, $usuario, $password, $base);

if(!$conexion) {
    die("Error de conexion" . mysqli_connect_error());
}
?>