<?php
require_once('conexion.php');
$monto = $_POST['txtMonto'];
$categoria = $_POST['txtCategoria'];
$concepto = $_POST['txtConcepto'];
$sqlInsert = 'INSERT INTO gastos (categoria,monto,concepto) VALUES (?,?,?)';
$stmt = $conexion->prepare($sqlInsert);
$stmt -> bind_param(('sis'),$categoria,$monto,$concepto);
if($stmt->execute()){
    header('Location: index.php?insertarphp=exito');
}else{
    header('Location: index.php?insertarphp=fallo');
}
?>