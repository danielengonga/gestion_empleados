export function registrarUsuario(datosUsuario) {
    fetch('../../../backend/controlador/c_registro.php', {
        method: 'POST',
        body: JSON.stringify(datosUsuario)
    });
}