<?php
require_once("../../../conexion/conexion.php");

class clase_personal
{
    private $db;
    public $vl_codigo;
    public $vl_apenom;
    public $vl_cedula;

    public function __construct()
    {
        $this->vl_codigo = "";
        $this->vl_apenom = "";
        $this->vl_cedula = "";
        $this->db = (new Conexion())->getConexion();
    }

    public function _consultartodo($valor)
    {
        if ($valor == '') {
            $dmlsentencia = "SELECT * FROM agmb_pers";
        } else {
            $dmlsentencia = "SELECT * FROM agmb_pers WHERE PER_APENOM LIKE '%" . $valor . "%'";
        }
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _consultarcodigo($valor)
    {
        $dmlsentencia = "SELECT * FROM agmb_pers WHERE PER_CODIGO = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _insertar($vl_apenom, $vl_cedula)
    {
        $dmlsentencia = "INSERT INTO agmb_pers (PER_APENOM, PER_CEDULA)
                         VALUES ('" . $vl_apenom . "', '" . $vl_cedula . "')";
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _eliminar($valor)
    {
        $dmlsentencia = "DELETE FROM agmb_pers WHERE PER_CODIGO = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _actualizar($vl_apenom, $vl_cedula, $id)
    {
        $dmlsentencia = "UPDATE agmb_pers
                         SET PER_APENOM = '" . $vl_apenom . "',
                             PER_CEDULA = '" . $vl_cedula . "'
                         WHERE PER_CODIGO = " . $id;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
}
?>