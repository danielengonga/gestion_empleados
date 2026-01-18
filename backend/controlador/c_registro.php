<?php
include_once("../modelo/m_registro.php");
include_once("../dao/conexion.php");
include_once("../dao/d_registro.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    //primr paso, instanciar el modelo con los datos recibidos de frontend almacenados en $_POST
    $data = json_decode(file_get_contents("php://input"), true);
    $usuario = new ModeloRegistro($data["nombre"], $data["apellido"], $data["departamento"], $data["usuario"], $data["contrasena"]);
    
    //segundo paso, verificar que los datos no estén vacíos

    foreach($usuario as $key => $value){
        if(empty($value)){
            http_response_code(400);
            echo "El campo $key está vacío.";
            exit();
        }
    }

    //tercer paso, guardar los datos en la base de datos llamando a dao
    try{
        if(guardarUsuario($conexion, $usuario)){
            http_response_code(201);
            echo "Usuario registrado exitosamente.";
        } else {
            http_response_code(500);
            echo "Error al registrar el usuario.";
        }

    }catch(Exception $e){
        http_response_code(500);
        echo "Error del servidor: " . $e->getMessage();

    }

}

if($_SERVER["REQUEST_METHOD"] == "GET"){

}
?>