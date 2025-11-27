<?php
$ruta_conexion = $_SERVER['DOCUMENT_ROOT'] . "/mac_school/conexion/conexion.php";
if (file_exists($ruta_conexion)) {
    require_once($ruta_conexion);
} else {
    require_once(__DIR__ . "/../../../conexion/conexion.php");
}
if (!class_exists('Conexion')) {
    die("Error");
}

$db = (new Conexion())->getConexion();
$sql_cursos = "SELECT * FROM agmb_fcur";
$resultado_cursos = $db->query($sql_cursos);
?>

<form action="../php/controlador_insertar.php" method="post"></form>

<form action="../php/controlador_insertar.php" method="post">
    <div>
        <h2 class="text-primary text-center">Nuevo Alumno</h2>
    </div>
    <div class="container">
        
        <div class="mb-3 row">
            <label for="txt_nombres" class="col-sm-4 col-form-label text-end"><b>Nombres Completos:</b></label>
            <div class="col-sm-8">
                <input type="text" class="form-control" name="txt_nombres" id="txt_nombres" 
                       maxlength="100" required placeholder="Ej: Maria Lopez">
            </div>
        </div>

        <div class="mb-3 row">
            <label for="lst_codcur" class="col-sm-4 col-form-label text-end"><b>Curso Asignado:</b></label>
            <div class="col-sm-8">
                <select class="form-select" name="lst_codcur" id="lst_codcur" required>
                    <option value="" selected disabled>-- Seleccione un Curso --</option>
                    
                    <?php
                    while ($fila = $resultado_cursos->fetch()) {
                        echo '<option value="' . $fila['FCU_COD'] . '">' . $fila['FCU_DESCRI'] . '</option>';
                    }
                    ?>
                    
                </select>
            </div>
        </div>
  
        <div class="mb-3 row mt-4">
            <div class="col-12 text-center">
                <button type="submit" class="btn btn-success">Guardar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>

    </div>
</form>