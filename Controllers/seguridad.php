<?php

// Construye una URL estable para cualquier controlador, aunque la solicitud esté anidada.
function urlControlador($ruta)
{
    $rutaScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $marcaControladores = '/Controllers/';
    $posicionControladores = strpos($rutaScript, $marcaControladores);
    if ($posicionControladores === false) {
        return ltrim($ruta, '/');
    }

    $baseProyecto = substr($rutaScript, 0, $posicionControladores);
    return $baseProyecto . '/Controllers/' . ltrim($ruta, '/');
}

// Inicia una sesión con cookies inaccesibles desde JavaScript y protección SameSite.
function iniciarSesionSegura()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        session_start();
    }
}

// Crea o recupera un token de sesión para formularios que cambian información.
function tokenCSRF()
{
    iniciarSesionSegura();
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['token_csrf'];
}

// Comprueba que la solicitud provenga de un formulario de la sesión actual.
function validarTokenCSRF($token)
{
    iniciarSesionSegura();
    return isset($_SESSION['token_csrf']) && is_string($token) && hash_equals($_SESSION['token_csrf'], $token);
}

// Guarda solo identificadores y datos públicos del usuario en la sesión.
function autenticarUsuario($usuario, $rol)
{
    iniciarSesionSegura();
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = (int) $usuario->id_usuario;
    $_SESSION['id_rol'] = (int) $usuario->id_rol;
    $_SESSION['nombre'] = $usuario->nombre;
    $_SESSION['email'] = $usuario->email;
    $_SESSION['rol'] = strtolower(trim($rol->nombre));
}

// Exige una sesión válida antes de mostrar contenido privado.
function exigirSesion()
{
    iniciarSesionSegura();
    if (empty($_SESSION['id_usuario']) || empty($_SESSION['rol'])) {
        header('Location: ' . urlControlador('Auth/login.php'));
        exit;
    }
}

// Restringe los controladores administrativos a cuentas con rol Administrador.
function exigirAdministrador()
{
    exigirSesion();
    if ($_SESSION['rol'] !== 'administrador') {
        header('Location: ' . urlControlador('Usuarios/portalUsuario.php'));
        exit;
    }
}

// Restringe el portal personal a cuentas con rol Cliente.
function exigirCliente()
{
    exigirSesion();
    if ($_SESSION['rol'] !== 'cliente') {
        header('Location: ' . urlControlador('index.php'));
        exit;
    }
}

// Dirige a cada cuenta al área correspondiente según su rol guardado.
function redirigirSegunRol()
{
    iniciarSesionSegura();
    if (($_SESSION['rol'] ?? '') === 'administrador') {
        header('Location: ' . urlControlador('index.php'));
        exit;
    }
    if (($_SESSION['rol'] ?? '') === 'cliente') {
        header('Location: ' . urlControlador('Usuarios/portalUsuario.php'));
        exit;
    }
}
