<?php
require_once('modelo.php');
$obj = new clase_alumnos(); 
$row = $obj->_consultarcodigo($_POST['codigo']); 
$fila = $row->fetch();
$datos = json_encode(array(
    "v_nombres" => $fila['ALU_NOMBRES'], 
    "v_codcur"  => $fila['ALU_CODCUR']
));

echo $datos;
?>