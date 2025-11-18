<?php
require_once('modelo.php'); 
?>

<link href="../../../Libs/sweetalert2-8.2.5/sweetalert.css" rel="stylesheet">
<script src="../../../Libs/jquery.min.js"></script>
<script src="../../../Libs/sweetalert2-8.2.5/sweetalert.min.js"></script>

<?php
$obj = new clase_asignaturas(); 
$result = $obj->_actualizar(
    $_POST['txt_nombre'],
    $_POST['txt_observa'],
    $_POST['txt_codigo']
);
if ($result)
{
    echo '<script>jQuery(function(){swal({
        title:"Actualización de Asignatura", 
        text:"Registro de Asignatura Actualizado", 
        type:"success", 
        confirmButtonText:"Aceptar"
    }, function(){location.href="../vistas/crud.php";});});</script>';
}
else
{
    echo '<script>jQuery(function(){swal({
        title:"Actualización de Asignatura", 
        text:"Error al Actualizar la Asignatura", 
        type:"danger", 
        confirmButtonText:"Aceptar"
    }, function(){location.href="../vistas/crud.php";});});</script>';
}
?>