<?php

// Se incluyen la conexión y el modelo relacionado Usuario.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Usuario.php';

// El modelo Rol representa la tabla roles.
class Rol extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla roles.
    public $id_rol, $nombre;

    // Busca un rol por su clave primaria.
    public static function obtenerPorId($id_rol)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM roles WHERE id_rol = ?");
        $preparacion->bind_param("i", $id_rol);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Rol::class);
    }

    // Busca un rol por nombre para asignar roles desde el servidor y no desde el formulario.
    public static function obtenerPorNombre($nombre)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM roles WHERE nombre = ? LIMIT 1");
        $preparacion->bind_param("s", $nombre);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Rol::class);
    }

    // Comprueba si ya existe al menos una cuenta administradora.
    public static function existeAdministrador()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT u.id_usuario FROM usuarios u INNER JOIN roles r ON u.id_rol = r.id_rol WHERE LOWER(r.nombre) = 'administrador' LIMIT 1");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->num_rows > 0;
    }

    // Obtiene todos los roles como objetos Rol.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM roles");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $roles = [];
        while ($rol = $resultadoDeLaBusqueda->fetch_object(Rol::class)) {
            array_push($roles, $rol);
        }
        return $roles;
    }

    // Devuelve los usuarios que tienen asignado este rol: Rol tiene muchos Usuarios.
    public function usuarios()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT * FROM usuarios WHERE id_rol = ?");
        $preparacion->bind_param("i", $this->id_rol);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $usuarios = [];
        while ($usuario = $resultadoDeLaBusqueda->fetch_object(Usuario::class)) {
            array_push($usuarios, $usuario);
        }
        return $usuarios;
    }
}
