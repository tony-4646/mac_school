<?php
require_once('modelo.php');
$obj = new clase_personal(); 
$row = $obj->_consultarcodigo($_POST['codigo']); 
$fila = $row->fetch();
$datos = json_encode(array(
    "v_apenom" => $fila['PER_APENOM'], 
    "v_cedula" => $fila['PER_CEDULA']
));

echo $datos;
?>