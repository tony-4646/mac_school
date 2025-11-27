<?php
require_once('../php/modelo.php');

$obj = new clase_personal();
$row = $obj->_consultarcodigo($_GET['v_id']);
$fila = $row->fetch();
?>
<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Actualizar Personal</title>
        
        <link href="../../../Libs/bootstrap-5.3.0/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
        <script src="../../../Libs/bootstrap-5.3.0/js/bootstrap.min.js" crossorigin="anonymous"></script>
        <script src="../../../Libs/jquery.min.js"></script>
        <script src="../../../Libs/ajax.js"></script>
    </head>
<body>
    <form action="../php/actualizar.php" method="post">
        
        <input type="hidden" id="txt_codigo" name="txt_codigo" value="<?php echo $fila['PER_CODIGO'];?>"> 
        
        <div class="mt-4">
            <h2 class="text-primary text-center">Actualizar Datos del Personal</h2>
        </div>
        
        <div class="container mt-4 alert alert-secondary col-6">
            
            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label text-end"><b>Apellidos y Nombres:</b></label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="txt_apenom" id="txt_apenom" 
                           maxlength="80" value="<?php echo $fila['PER_APENOM'];?>" required>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label text-end"><b>Cédula:</b></label>
                <div class="col-sm-8">
                    <input type="number" class="form-control" name="txt_cedula" id="txt_cedula" 
                           maxlength="10" value="<?php echo $fila['PER_CEDULA'];?>" required>
                </div>
            </div>
            
            <div class="mb-3 row mt-4">
                <div class="col-12 text-center">
                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                    <a href="../vistas/crud.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </div>

        </div>
    </form>
</body>
</html>