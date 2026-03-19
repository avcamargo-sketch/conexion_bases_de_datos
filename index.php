<?php
include("conexion.php");

// Consulta
$sql = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "Nombre: " . $fila['nombre'] . "<br>";
        echo "Correo: " . $fila['correo'] . "<br><br>";
    }
} else {
    echo "Error en la consulta: " . mysqli_error($conexion);
}
?>