import { registrarUsuario } from "../servicio/s_registro.js";

let formulario = document.getElementById("formulario_registro");

formulario.addEventListener("submit", e => {
    e.preventDefault();
    let datos = new FormData(formulario);

    //verificar antes de enviar a backend
    //1. Verificar que los datos no estén vacíos
    datos.forEach((value, key) => {
        if (value.trim() === "") {
            alert(`El campo ${key} no puede estar vacío`);
            throw new Error(`El campo ${key} no puede estar vacío`);
        }
    });

    //Después de verificar, enviar los datos al backend
    //1. Llamar al sevicio
    //registrarUsuario(Object.fromEntries(datos.entries()));
    registrarUsuario({
        nombre: datos.get("nombre"),
        apellido: datos.get("apellido"),
        usuario: datos.get("usuario"),
        contrasena: datos.get("contrasena"),
        departamento: datos.get("departamento"),
        
    })

});