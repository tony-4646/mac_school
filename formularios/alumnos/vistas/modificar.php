<?php
require_once('../php/modelo.php');
require_once("../../../conexion/conexion.php"); 

$obj = new clase_alumnos();
$row = $obj->_consultarcodigo($_GET['v_id']);
$fila_alumno = $row->fetch();

$db = (new Conexion())->getConexion();
$sql_cursos = "SELECT * FROM agmb_fcur";
$resultado_cursos = $db->query($sql_cursos);
?>

<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Actualizar Alumno</title>
        
        <link href="../../../Libs/bootstrap-5.3.0/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
        <script src="../../../Libs/bootstrap-5.3.0/js/bootstrap.min.js" crossorigin="anonymous"></script>
        <script src="../../../Libs/jquery.min.js"></script>
        <script src="../../../Libs/ajax.js"></script>
    </head>
<body>
    <form action="../php/actualizar.php" method="post">
        
        <input type="hidden" id="txt_codigo" name="txt_codigo" value="<?php echo $fila_alumno['ALU_NMATRI'];?>"> 
        
        <div class="mt-4">
            <h2 class="text-primary text-center">Actualizar Datos del Alumno</h2>
        </div>
        
        <div class="container mt-4 alert alert-secondary col-6">
            
            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label text-end"><b>Nombres Completos:</b></label>
                <div class="col-sm-8">
                    <input type="text" class="form-control" name="txt_nombres" id="txt_nombres" 
                           maxlength="100" value="<?php echo $fila_alumno['ALU_NOMBRES'];?>" required>
                </div>
            </div>

            <div class="mb-3 row">
                <label class="col-sm-4 col-form-label text-end"><b>Curso Asignado:</b></label>
                <div class="col-sm-8">
                    <select class="form-select" name="lst_codcur" id="lst_codcur" required>
                        <option value="" disabled>-- Seleccione un Curso --</option>
                        
                        <?php
                        while ($fila_curso = $resultado_cursos->fetch()) {
                            if ($fila_curso['FCU_COD'] == $fila_alumno['ALU_CODCUR']) {
                                $seleccionado = "selected"; 
                            } else {
                                $seleccionado = "";
                            }

                            echo '<option value="' . $fila_curso['FCU_COD'] . '" ' . $seleccionado . '>' . $fila_curso['FCU_DESCRI'] . '</option>';
                        }
                        ?>
                        
                    </select>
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