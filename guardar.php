<?php
// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "afiliacion_db");

// Verificar conexión
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

// Recibir datos del formulario
$nombre_completo   = $_POST['nombre_completo'];
$edad              = $_POST['edad'];
$curp              = $_POST['curp'];
$estado            = $_POST['estado'];
$ciudad            = $_POST['ciudad'];
$domicilio         = $_POST['domicilio'];
$telefono          = $_POST['telefono'];
$correo_electronico= $_POST['correo_electronico'];

// Insertar en la base de datos
$sql = "INSERT INTO afiliados 
        (nombre_completo, edad, curp, estado, ciudad, domicilio, telefono, correo_electronico)
        VALUES ('$nombre_completo', '$edad', '$curp', '$estado', '$ciudad', '$domicilio', '$telefono', '$correo_electronico')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2 style='color:green; text-align:center;'>Felicidades te afiliaciste correctamente</h2>";
    echo "<p style='text-align:center;'><a href='index.html'>Volver al formulario</a></p>";
} else {
    echo "<h2 style='color:red; text-align:center;'>No te puedes afiliar " . $conexion->error . "</h2>";
}

$conexion->close();
?>
