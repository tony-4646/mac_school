<?php
require_once("../php/modelo.php");

$mclase = new clase_alumnos();
$registros = $mclase->_consultartodo($_POST['valor']);

echo "<table id='tabla' name='tabla' class='table table-bordered'>
        <thead class='bg-primary text-light text-center'>
            <tr>
                <th>#</th>
                <th>MATRÍCULA</th>
                <th>NOMBRES DEL ALUMNO</th>
                <th>CÓD. CURSO</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>";

    $f = 1;
    while ($fila = $registros->fetch())
    {
        echo "<tr>
                <td>".$f."</td>
                <td>".$fila['ALU_NMATRI']."</td> 
                <td>".$fila['ALU_NOMBRES']."</td>
                <td>".$fila['ALU_CODCUR']."</td>

                <td class='text-center'>
                    <a href='../vistas/modificar.php?v_id=".$fila['ALU_NMATRI']."'>
                        <img src='../../../Src/imgs/edit.png'>
                    </a>
                </td>
                <td class='text-center'>
                    <img src='../../../Src/imgs/delete.png' 
                         onclick='ajax_eli_alumno(".$fila['ALU_NMATRI'].");' 
                         data-bs-toggle='modal' 
                         data-bs-target='#eliminar'>
                </td>
            
            </tr>";
        $f++;
    }

echo "</table>";
?>