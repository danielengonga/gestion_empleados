<?php
Class ModeloRegistro {
    public $nombre;
    public $apellido;
    public $departamento;
    public $usuario;
    public $contrasena;
    
    function __construct($nombre, $apellido, $departamento, $usuario, $contrasena){
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->departamento = $departamento;
        $this->usuario = $usuario;
        $this->contrasena = $contrasena;
    }

}
?>