<?php

// Se incluyen los modelos que representan las relaciones de Usuario.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Rol.php';
require_once __DIR__ . '/Reserva.php';

// El modelo Usuario representa la tabla usuarios y sus operaciones.
class Usuario extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla usuarios.
    public $id_usuario, $id_rol, $nombre, $telefono, $email, $password;

    // Inserta un usuario nuevo y obtiene el rol mediante su clave foránea.
    public function crear()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "INSERT INTO usuarios (id_rol, nombre, telefono, email, password) VALUES (?, ?, ?, ?, ?)");
        $preparacion->bind_param("issss", $this->id_rol, $this->nombre, $this->telefono, $this->email, $this->password);
        return $preparacion->execute();
    }

    // Actualiza los datos del usuario identificado por su clave primaria.
    public function actualizar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE usuarios SET id_rol = ?, nombre = ?, telefono = ?, email = ?, password = ? WHERE id_usuario = ?");
        $preparacion->bind_param("issssi", $this->id_rol, $this->nombre, $this->telefono, $this->email, $this->password, $this->id_usuario);
        return $preparacion->execute();
    }

    // Actualiza únicamente el hash de clave para migrar cuentas existentes al iniciar sesión.
    public function actualizarPassword($passwordHash)
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE usuarios SET password = ? WHERE id_usuario = ?");
        $preparacion->bind_param("si", $passwordHash, $this->id_usuario);
        return $preparacion->execute();
    }

    // Elimina al usuario identificado por su clave primaria.
    public function eliminar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "DELETE FROM usuarios WHERE id_usuario = ?");
        $preparacion->bind_param("i", $this->id_usuario);
        return $preparacion->execute();
    }

    // Busca un usuario y devuelve el resultado como un objeto Usuario.
    public static function obtenerPorId($id_usuario)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM usuarios WHERE id_usuario = ?");
        $preparacion->bind_param("i", $id_usuario);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Usuario::class);
    }

    // Busca una cuenta por email para validar el acceso sin exponer la contraseña.
    public static function obtenerPorEmail($email)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM usuarios WHERE email = ? LIMIT 1");
        $preparacion->bind_param("s", $email);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Usuario::class);
    }

    // Obtiene todos los usuarios como objetos Usuario.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM usuarios");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $usuarios = [];
        while ($usuario = $resultadoDeLaBusqueda->fetch_object(Usuario::class)) {
            array_push($usuarios, $usuario);
        }
        return $usuarios;
    }

    // Comprueba si el email ya pertenece a otro usuario antes de crear o editar.
    public static function existeEmail($email, $id_usuario = 0)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT id_usuario FROM usuarios WHERE email = ? AND id_usuario <> ? LIMIT 1");
        $preparacion->bind_param("si", $email, $id_usuario);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->num_rows > 0;
    }

    // Devuelve el rol asociado al usuario: Usuario pertenece a un Rol.
    public function rol()
    {
        return Rol::obtenerPorId($this->id_rol);
    }

    // Devuelve todas las reservas asociadas al usuario.
    public function reservas()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT * FROM reservas WHERE id_usuario = ?");
        $preparacion->bind_param("i", $this->id_usuario);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $reservas = [];
        while ($reserva = $resultadoDeLaBusqueda->fetch_object(Reserva::class)) {
            array_push($reservas, $reserva);
        }
        return $reservas;
    }

    // Obtiene los turnos relacionados al usuario a través de la tabla reservas.
    public function turnos()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT t.* FROM turnos t INNER JOIN reservas r ON t.id_turno = r.id_turno WHERE r.id_usuario = ?");
        $preparacion->bind_param("i", $this->id_usuario);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $turnos = [];
        while ($turno = $resultadoDeLaBusqueda->fetch_object(Turno::class)) {
            array_push($turnos, $turno);
        }
        return $turnos;
    }
}

