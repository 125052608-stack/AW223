<?php

require_once ("conexion.php");
/* Aqui se ocupa la propiedad name html */
$nombre = $_POST['txtNombre'];
$correo = $_POST['txtCorreo'];
$mensaje = $_POST['txtMensaje'];

/* aqui se ocupa la propiedad id de html */
$sqlInsert = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES (?, ?, ?)";

$stmt = $conexion->prepare($sqlInsert);
$stmt->bind_param("sss", $nombre, $correo, $mensaje);

if ($stmt->execute()) {
    echo "Mensaje guardado";
} else {
    echo "Error al intentar guardar el mensaje";
}

?>
