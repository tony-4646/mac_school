<?php
require_once("../../../conexion/conexion.php");

class clase_asignaturas
{
    private $db;
    public $vl_id;
    public $vl_nombre;
    public $vl_observacion;

    public function __construct()
    {
        $this->vl_id = "";
        $this->vl_nombre = "";
        $this->vl_observacion = "";
        $this->db = (new Conexion())->getConexion();
    }

    public function _consultartodo($valor)
    {
        if ($valor == '') {
            $dmlsentencia = "select * from agmb_asig";
        } else {
            $dmlsentencia = "select * from agmb_asig where ASIG_NOMBRE like '%" . $valor . "%'";
        }
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _consultarcodigo($valor)
    {
        $dmlsentencia = "SELECT * FROM agmb_asig WHERE ASIG_CODIGO = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _insertar($vl_nombre, $vl_observacion)
    {
        $dmlsentencia = "INSERT INTO agmb_asig (ASIG_NOMBRE, ASIG_OBSERV)
                         VALUES ('" . $vl_nombre . "', '" . $vl_observacion . "')";
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _eliminar($valor)
    {
        $dmlsentencia = "DELETE FROM agmb_asig WHERE ASIG_CODIGO = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _actualizar($nombre, $observ, $id)
    {
        $dmlsentencia = "UPDATE agmb_asig
                         SET ASIG_NOMBRE = '" . $nombre . "',
                             ASIG_OBSERV = '" . $observ . "'
                         WHERE ASIG_CODIGO = " . $id;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
}
?>