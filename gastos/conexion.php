<?php
$ser = 'localhost';
$usu = 'root';
$pswd = '';
$bd = 'gastos_db';
$conexion = new mysqli($ser,$usu,$pswd,$bd);
if($conexion->connect_error){
    die('Error: no se pudo cargar la base de datos'.$conexion->connect_error);
}
?>