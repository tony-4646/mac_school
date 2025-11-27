<?php
    require_once('modelo.php');
?>

<link href="../../../Libs/sweetalert2-8.2.5/sweetalert.css" rel="stylesheet">
<script src="../../../Libs/jquery.min.js"></script>
<script src="../../../Libs/sweetalert2-8.2.5/sweetalert.min.js"></script>

<?php
    $obj = new clase_alumnos(); 
    $result = $obj->_insertar(
        $_POST['txt_nombres'],
        $_POST['lst_codcur']
    );

    if ($result) {
        echo '<script>jQuery(function(){swal({
            title:"Guardar Alumno", 
            text:"Registro de Alumno Guardado Exitosamente", 
            type:"success", 
            confirmButtonText:"Aceptar"
        }, function(){location.href="../vistas/crud.php";});});</script>';
    } else {
        echo '<script>jQuery(function(){swal({
            title:"Guardar Alumno", 
            text:"Error al Guardar el Alumno", 
            type:"error", 
            confirmButtonText:"Aceptar"
        }, function(){location.href="../vistas/crud.php";});});</script>';
    }
?>