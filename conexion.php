<?php
$servidor = "localhost";
$usuario = "root";
$contrasena = "";
$base_datos = "conexion_php";

$conexion = mysqli_connect($servidor, $usuario, $contrasena, $base_datos);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}

echo "Conexión exitosa";
?>