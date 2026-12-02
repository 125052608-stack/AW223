<?php

$servidor = "localhost";
$usuario = "root";
$password =  "";
$baseDatos = "portafolio_db";

$conexion = new mysqli($servidor, $usuario, $password, $baseDatos);

if($conexion->connect_error){
    die("Error de conexión: ".$conexion->connect_error);
}

echo "Conexión exitosa <br>";
?>

<?php
$servidor = 'localhost';
$usuario = 'root';
$password = '';
$baseDatos = 'nombredelabase';

$conexion = new mysqli($servidor, $usuario, $password, $baseDatos);

if($conexion-> connect_error){
    die('error:'.$conexion->connect_error);
}
echo 'conexion exitosa <br>';
?>