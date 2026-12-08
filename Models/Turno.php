<?php

// Se incluyen la conexión y los modelos relacionados con Turno.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Cancha.php';
require_once __DIR__ . '/Reserva.php';

// El modelo Turno representa la tabla turnos.
class Turno extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla turnos.
    public $id_turno, $id_cancha, $hora_inicio, $hora_fin, $fecha, $precio, $id_reserva_activa;

    // Inserta un turno para una cancha, fecha y rango horario.
    public function crear()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "INSERT INTO turnos (id_cancha, hora_inicio, hora_fin, fecha, precio) VALUES (?, ?, ?, ?, ?)");
        $preparacion->bind_param("isssd", $this->id_cancha, $this->hora_inicio, $this->hora_fin, $this->fecha, $this->precio);
        return $preparacion->execute();
    }

    // Actualiza la cancha, fecha u horario de un turno existente.
    public function actualizar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE turnos SET id_cancha = ?, hora_inicio = ?, hora_fin = ?, fecha = ?, precio = ? WHERE id_turno = ?");
        $preparacion->bind_param("isssdi", $this->id_cancha, $this->hora_inicio, $this->hora_fin, $this->fecha, $this->precio, $this->id_turno);
        return $preparacion->execute();
    }

    // Elimina un turno por su clave primaria.
    public function eliminar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "DELETE FROM turnos WHERE id_turno = ?");
        $preparacion->bind_param("i", $this->id_turno);
        return $preparacion->execute();
    }

    // Busca un turno y devuelve el resultado como un objeto Turno.
    public static function obtenerPorId($id_turno)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM turnos WHERE id_turno = ?");
        $preparacion->bind_param("i", $id_turno);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Turno::class);
    }

    // Obtiene todos los turnos como objetos Turno.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM turnos");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $turnos = [];
        while ($turno = $resultadoDeLaBusqueda->fetch_object(Turno::class)) {
            array_push($turnos, $turno);
        }
        return $turnos;
    }

    // Obtiene los turnos sin reserva y conserva el turno de una reserva al editarla.
    public static function obtenerDisponibles($id_reserva = 0)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT DISTINCT t.* FROM turnos t INNER JOIN canchas c ON c.id_cancha = t.id_cancha LEFT JOIN reservas r ON t.id_turno = r.id_turno AND r.estado <> 'Cancelada' WHERE (c.estado = 'Disponible' AND r.id_reserva IS NULL AND t.fecha >= CURDATE()) OR r.id_reserva = ? ORDER BY t.fecha, t.hora_inicio");
        $preparacion->bind_param("i", $id_reserva);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $turnos = [];
        while ($turno = $resultadoDeLaBusqueda->fetch_object(Turno::class)) {
            array_push($turnos, $turno);
        }
        return $turnos;
    }

    // Obtiene los turnos de una fecha junto con las reservas activas de cada cancha.
    public static function obtenerAgendaFecha($fecha)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT t.*, r.id_reserva AS id_reserva_activa FROM turnos t LEFT JOIN reservas r ON r.id_turno = t.id_turno AND COALESCE(r.estado, 'Confirmada') <> 'Cancelada' WHERE t.fecha = ? ORDER BY t.id_cancha, t.hora_inicio");
        $preparacion->bind_param("s", $fecha);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $turnos = [];
        while ($turno = $resultadoDeLaBusqueda->fetch_object(Turno::class)) {
            array_push($turnos, $turno);
        }
        return $turnos;
    }

    // Comprueba que la cancha no tenga otro turno que se cruce en fecha y horario.
    public static function haySuperposicion($id_cancha, $fecha, $hora_inicio, $hora_fin, $id_turno = 0)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT id_turno FROM turnos WHERE id_cancha = ? AND fecha = ? AND hora_inicio < ? AND hora_fin > ? AND id_turno <> ? LIMIT 1");
        $preparacion->bind_param("isssi", $id_cancha, $fecha, $hora_fin, $hora_inicio, $id_turno);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->num_rows > 0;
    }

    // Devuelve la cancha a la que pertenece el turno: Turno pertenece a una Cancha.
    public function cancha()
    {
        return Cancha::obtenerPorId($this->id_cancha);
    }

    // Devuelve las reservas vinculadas; el SQL actual permite más de una por turno.
    public function reservas()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT * FROM reservas WHERE id_turno = ?");
        $preparacion->bind_param("i", $this->id_turno);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $reservas = [];
        while ($reserva = $resultadoDeLaBusqueda->fetch_object(Reserva::class)) {
            array_push($reservas, $reserva);
        }
        return $reservas;
    }
}

