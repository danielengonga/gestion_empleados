<?php
    $conexion = null;

    function conectarBD(){
        global $conexion;
        $host = "localhost";
        $usuario = "root";
        $contrasena = "";
        $baseDeDatos = "gestion_empleados";

        try {
            $conexion = new PDO("mysql:host=$host;dbname=$baseDeDatos", $usuario, $contrasena);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            echo "Error de conexión: " . $e->getMessage();
            exit();
        }
    }

    $conexion = conectarBD();
?>
