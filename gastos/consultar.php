<?php
function consultar (){
    require_once('conexion.php');
    $sqlSelect = 'SELECT * from gastos';
    try{
        $stmt = mysqli_query($conexion,$sqlSelect);
        mysqli_close($conexion);
        return $stmt;
    }catch (Exception $e){
        die('Ocurrio un error al hacer la consulta'.$e->getMessage());
    }
    
}
?>