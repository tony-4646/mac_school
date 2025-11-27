<?php
    require_once('modelo.php');
?>

<link href="../../../Libs/sweetalert2-8.2.5/sweetalert.css" rel="stylesheet">
<script src="../../../Libs/jquery.min.js"></script>
<script src="../../../Libs/sweetalert2-8.2.5/sweetalert.min.js"></script>

<?php
    $obj = new clase_personal(); 
    $result = $obj->_insertar(
        $_POST['txt_apenom'],
        $_POST['txt_cedula']
    );

    if ($result) {
        echo '<script>jQuery(function(){swal({
            title:"Guardar Personal", 
            text:"Registro de Personal Guardado Exitosamente", 
            type:"success", 
            confirmButtonText:"Aceptar"
        }, function(){location.href="../vistas/crud.php";});});</script>';
    } else {
        echo '<script>jQuery(function(){swal({
            title:"Guardar Personal", 
            text:"Error al Guardar el Personal", 
            type:"error", 
            confirmButtonText:"Aceptar"
        }, function(){location.href="../vistas/crud.php";});});</script>';
    }
?>