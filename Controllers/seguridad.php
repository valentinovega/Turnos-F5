<?php

// Inicia la sesión cuando todavía no existe una sesión activa.
function iniciarSesion()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Crea o recupera el token que protege los formularios.
function tokenCSRF()
{
    iniciarSesion();

    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

// Comprueba que el formulario pertenezca a la sesión actual.
function validarTokenCSRF($token)
{
    iniciarSesion();

    return isset($_SESSION['token_csrf'])
        && is_string($token)
        && hash_equals($_SESSION['token_csrf'], $token);
}

// Guarda los datos necesarios del usuario autenticado.
function autenticarUsuario($usuario, $rol)
{
    iniciarSesion();
    session_regenerate_id(true);

    $_SESSION['id_usuario'] = (int) $usuario->id_usuario;
    $_SESSION['id_rol'] = (int) $usuario->id_rol;
    $_SESSION['nombre'] = $usuario->nombre;
    $_SESSION['email'] = $usuario->email;
    $_SESSION['rol'] = strtolower(trim($rol->nombre));
}

// Comprueba si existe una sesión iniciada.
function exigirSesion()
{
    iniciarSesion();

    return !empty($_SESSION['id_usuario'])
        && !empty($_SESSION['rol']);
}

// Comprueba si la sesión pertenece a un administrador.
function exigirAdministrador()
{
    return exigirSesion()
        && $_SESSION['rol'] === 'administrador';
}

// Comprueba si la sesión pertenece a un cliente.
function exigirCliente()
{
    return exigirSesion()
        && $_SESSION['rol'] === 'cliente';
}
