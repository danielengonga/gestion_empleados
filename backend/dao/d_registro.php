<?php
function guardarUsuario($conexion, $usuario){
    try {
        $sql = "INSERT INTO usuarios (nombre, apellidos, departamento, usuario, contrasena) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->execute([$usuario->nombre, 
                        $usuario->apellido, 
                        $usuario->departamento, 
                        $usuario->usuario, 
                        $usuario->contrasena]);
        return true;
    } catch (Exception $e) {
        return false;
    }
}

?>