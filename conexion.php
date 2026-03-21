<?php
$servidor = "localhost";

// Se define el usuario de acceso a MySQL.
// En XAMPP, por defecto el usuario es "root".
$usuario = "root";

// Se define la contraseña del usuario.
// En XAMPP normalmente está vacía (""), por eso no se escribe nada.
$password = "";

// Se define el nombre de la base de datos a la que se desea conectar.
// Debe coincidir EXACTAMENTE con la creada en phpMyAdmin.
$bd = "conexion_php";

// Crear conexión:
// Se crea un objeto de tipo mysqli, que representa la conexión a la base de datos.
// Se pasan como parámetros: servidor, usuario, contraseña y nombre de la BD.
// Esto establece el canal de comunicación entre PHP y MySQL.
$conn = new mysqli($servidor, $usuario, $password, $bd);

// Verificar conexión:
// Se evalúa si ocurrió un error durante la conexión.
// connect_error es una propiedad que contiene el mensaje de error si falla.
if ($conn->connect_error) {
    
    // die() detiene completamente la ejecución del script.
    // Muestra un mensaje indicando el error de conexión.
    // Se concatena (.) el texto con el mensaje real del error.
    die("Error de conexión: " . $conn->connect_error);
}

// Si no entra al if, significa que la conexión fue exitosa
// y el objeto $conn queda listo para ejecutar consultas SQL (INSERT, SELECT, etc.)

?>