<?php
require_once('modelo.php'); 
?>

<link href="../../../Libs/sweetalert2-8.2.5/sweetalert.css" rel="stylesheet">
<script src="../../../Libs/jquery.min.js"></script>
<script src="../../../Libs/sweetalert2-8.2.5/sweetalert.min.js"></script>

<?php
$obj = new clase_alumnos(); 
$result = $obj->_actualizar(
    $_POST['txt_nombres'],
    $_POST['lst_codcur'],
    $_POST['txt_codigo']
);
if ($result)
{
    echo '<script>jQuery(function(){swal({
        title:"Actualización de Alumno", 
        text:"Registro de Alumno Actualizado", 
        type:"success", 
        confirmButtonText:"Aceptar"
    }, function(){location.href="../vistas/crud.php";});});</script>';
}
else
{
    echo '<script>jQuery(function(){swal({
        title:"Actualización de Alumno", 
        text:"Error al Actualizar el Alumno", 
        type:"error", 
        confirmButtonText:"Aceptar"
    }, function(){location.href="../vistas/crud.php";});});</script>';
}
?>