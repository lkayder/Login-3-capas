<?php
class Usuario {
    private $id;
    private $usuario;
    private $clave;
    private $rol;

    public function __construct($id = null, $usuario = "", $clave = "", $rol = "") {
        $this->id = $id;
        $this->usuario = $usuario;
        $this->clave = $clave;
        $this->rol = $rol;
    }

    public function getId() { return $this->id; }
    public function getUsuario() { return $this->usuario; }
    public function getClave() { return $this->clave; }
    public function getRol() { return $this->rol; }
}
?>
