<?php
require_once("../../../conexion/conexion.php");

class clase_alumnos
{
    private $db;
    public $vl_nmatri;
    public $vl_nombres;
    public $vl_codcur;

    public function __construct()
    {
        $this->vl_nmatri = "";
        $this->vl_nombres = "";
        $this->vl_codcur = "";
        $this->db = (new Conexion())->getConexion();
    }

    public function _consultartodo($valor)
    {
        if ($valor == '') {
            $dmlsentencia = "SELECT * FROM agmb_alum";
        } else {
            $dmlsentencia = "SELECT * FROM agmb_alum WHERE ALU_NOMBRES LIKE '%" . $valor . "%'";
        }
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _consultarcodigo($valor)
    {
        $dmlsentencia = "SELECT * FROM agmb_alum WHERE ALU_NMATRI = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _insertar($vl_nombres, $vl_codcur)
    {
        $dmlsentencia = "INSERT INTO agmb_alum (ALU_NOMBRES, ALU_CODCUR)
                         VALUES ('" . $vl_nombres . "', '" . $vl_codcur . "')";
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _eliminar($valor)
    {
        $dmlsentencia = "DELETE FROM agmb_alum WHERE ALU_NMATRI = " . $valor;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }

    public function _actualizar($vl_nombres, $vl_codcur, $id)
    {
        $dmlsentencia = "UPDATE agmb_alum
                         SET ALU_NOMBRES = '" . $vl_nombres . "',
                             ALU_CODCUR = '" . $vl_codcur . "'
                         WHERE ALU_NMATRI = " . $id;
        $registros = $this->db->query($dmlsentencia);
        return $registros;
    }
}
?>