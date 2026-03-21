<?php
// include() permite importar y ejecutar el contenido de otro archivo PHP.
// En este caso, se incluye "conexion.php", donde ya se creó la conexión a la BD.
// Esto hace que la variable $conn esté disponible en este archivo.
include("conexion.php");

// Se verifica el método de la petición HTTP.
// $_SERVER["REQUEST_METHOD"] contiene el tipo de solicitud (GET o POST).
// Aquí se comprueba que el formulario fue enviado mediante POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Se obtiene el valor enviado desde el formulario en el campo "nombre".
    // $_POST['nombre'] captura ese dato.
    // real_escape_string() limpia el texto para evitar errores o inyección SQL básica.
    $nombre = $conn->real_escape_string($_POST['nombre']);

    // Se obtiene el valor del campo "correo" desde el formulario.
    // También se aplica sanitización básica para evitar problemas en la consulta.
    $correo = $conn->real_escape_string($_POST['correo']);

    // Se define la consulta SQL que se va a ejecutar.
    // INSERT INTO indica que se insertarán datos en la tabla "usuarios".
    // (nombre, correo) son las columnas donde se guardarán los datos.
    // VALUES contiene los valores que se insertarán (variables capturadas).
    $sql = "INSERT INTO usuarios (nombre, correo)
            VALUES ('$nombre', '$correo')";

    // Se ejecuta la consulta SQL utilizando el método query() del objeto $conn.
    // Este método envía la instrucción a MySQL.
    // Si la ejecución es correcta, devuelve TRUE.
    if ($conn->query($sql) === TRUE) {

        // Si la consulta se ejecuta correctamente,
        // se muestra un mensaje al usuario en el navegador.
        echo "Datos insertados correctamente<br><br>";

    } else {

        // Si ocurre un error, se muestra el mensaje generado por MySQL.
        // $conn->error contiene información detallada del fallo.
        echo "Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html>
<body>

<h2>Formulario</h2>

<form method="POST">
    Nombre:<br>
    <input type="text" name="nombre"><br><br>

    Correo:<br>
    <input type="email" name="correo"><br><br>

    <input type="submit" value="Guardar">
</form>

</body>
</html>