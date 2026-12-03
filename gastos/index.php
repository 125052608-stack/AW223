<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gastos</title>
    <link href='css/estilos.css' rel='stylesheet'/>
</head>
<body>
    <h1>Registro de Gastos</h1>
    <div class='registro'>
        <form action="registrar.php" method='POST'>
            <label  for="">Monto</label>
            <input name='txtMonto'type="number">
            <label for="">cate</label>
            <input name='txtCategoria'type="text">
            <label for="">concepto</label>
            <input name='txtConcepto'type="text">
            <input  value='Enviar' type="submit">
        </form>
    </div>
    <div>
        <h1>Tabla de gastos</h1>
        <table>
            <thead>
                <tr>
                    <th>Concepto</th>
                    <th>Monto</th>
                    <th>Categoria</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Cambio de Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    require_once('consultar.php');
                    $respuesta = consultar();
                    $contador = 0;
                    $suma =0;
                    while($arrRe = mysqli_fetch_array($respuesta)){
                        if($arrRe['pagado'] == 0){
                            $contador++;
                        }else{
                            $suma += $arrRe['monto'];
                        }
                        echo('<tr><td>'.$arrRe['concepto'].'</td><td>'.$arrRe['monto'].
                        '</td><td>'.$arrRe['categoria'].'</td><td>'.$arrRe['fecha'].'</td><td>'
                        .$arrRe['pagado']."</td><td><a class='boton' href='cambio.php?id=".$arrRe['id']."'>Cambiar Estado</a></td></tr>");
                    }
                ?>
            </tbody>
        </table>
    </div>
    <p>
        SIN PAGAR: <strong><?php echo $contador?></strong>
    </p>
    <p>
        Suma: <strong><?php echo $suma?></strong>
    </p>
    <script src='js/AlertInsert.js'></script>
    <script src='js/AlertUpdate.js'></script>
</body>
</html>