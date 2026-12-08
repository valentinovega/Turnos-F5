<?php

// Se incluyen la conexión y los modelos a los que referencia una reserva.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Usuario.php';
require_once __DIR__ . '/Turno.php';
require_once __DIR__ . '/MetodoDePago.php';

// El modelo Reserva representa la tabla reservas y sus relaciones.
class Reserva extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla reservas.
    public $id_reserva, $id_usuario, $id_turno, $id_metodo_de_pago, $estado, $fecha_creacion;

    // Inserta una reserva usando las claves foráneas de usuario, turno y pago.
    public function crear()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "INSERT INTO reservas (id_usuario, id_turno, id_metodo_de_pago, estado) VALUES (?, ?, ?, ?)");
        $preparacion->bind_param("iiis", $this->id_usuario, $this->id_turno, $this->id_metodo_de_pago, $this->estado);
        return $preparacion->execute();
    }

    // Reserva un espacio horario de forma atómica para impedir dos solicitudes simultáneas.
    public static function reservarHorario($id_usuario, $id_cancha, $id_metodo_de_pago, $fecha, $hora_inicio, $hora_fin, $nombre, $telefono, &$idReservaCreada = null)
    {
        $idReservaCreada = null;
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $conexion = $conexionAMysql->conexion;

        try {
            $conexion->begin_transaction();

            // Bloquea la cancha mientras revisa y registra el espacio elegido.
            $consultaCancha = mysqli_prepare($conexion, "SELECT estado FROM canchas WHERE id_cancha = ? FOR UPDATE");
            $consultaCancha->bind_param("i", $id_cancha);
            $consultaCancha->execute();
            $cancha = $consultaCancha->get_result()->fetch_assoc();
            if (!$cancha || strcasecmp(trim((string) $cancha['estado']), 'Disponible') !== 0) {
                $conexion->rollback();
                return 'cancha_no_disponible';
            }

            // Comprueba y bloquea la cuenta cliente para guardar sus datos de contacto.
            $consultaCliente = mysqli_prepare($conexion, "SELECT id_usuario FROM usuarios WHERE id_usuario = ? FOR UPDATE");
            $consultaCliente->bind_param("i", $id_usuario);
            $consultaCliente->execute();
            if ($consultaCliente->get_result()->num_rows === 0) {
                $conexion->rollback();
                return 'error';
            }

            // Impide ocupar un espacio que se cruce con una reserva no cancelada.
            $consultaReserva = mysqli_prepare($conexion, "SELECT r.id_reserva FROM turnos t INNER JOIN reservas r ON r.id_turno = t.id_turno WHERE t.id_cancha = ? AND t.fecha = ? AND t.hora_inicio < ? AND t.hora_fin > ? AND COALESCE(r.estado, 'Confirmada') <> 'Cancelada' LIMIT 1 FOR UPDATE");
            $consultaReserva->bind_param("isss", $id_cancha, $fecha, $hora_fin, $hora_inicio);
            $consultaReserva->execute();
            if ($consultaReserva->get_result()->num_rows > 0) {
                $conexion->rollback();
                return 'turno_ocupado';
            }

            // Actualiza los datos de contacto enviados en la confirmación del turno.
            $actualizarCliente = mysqli_prepare($conexion, "UPDATE usuarios SET nombre = ?, telefono = ? WHERE id_usuario = ?");
            $actualizarCliente->bind_param("ssi", $nombre, $telefono, $id_usuario);
            $actualizarCliente->execute();

            // Reutiliza el turno exacto si ya estaba creado o lo registra al reservarlo.
            $consultaTurno = mysqli_prepare($conexion, "SELECT id_turno, precio FROM turnos WHERE id_cancha = ? AND fecha = ? AND hora_inicio = ? AND hora_fin = ? ORDER BY id_turno LIMIT 1 FOR UPDATE");
            $consultaTurno->bind_param("isss", $id_cancha, $fecha, $hora_inicio, $hora_fin);
            $consultaTurno->execute();
            $turno = $consultaTurno->get_result()->fetch_assoc();

            if ($turno) {
                $id_turno = (int) $turno['id_turno'];
                $precio = (float) $turno['precio'];
            } else {
                $precio = 30000.00;
                $crearTurno = mysqli_prepare($conexion, "INSERT INTO turnos (id_cancha, hora_inicio, hora_fin, fecha, precio) VALUES (?, ?, ?, ?, ?)");
                $crearTurno->bind_param("isssd", $id_cancha, $hora_inicio, $hora_fin, $fecha, $precio);
                $crearTurno->execute();
                $id_turno = (int) $conexion->insert_id;
            }

            // Guarda la solicitud; el precio queda únicamente en el registro del turno.
            $estado = 'Pendiente';
            $crearReserva = mysqli_prepare($conexion, "INSERT INTO reservas (id_usuario, id_turno, id_metodo_de_pago, estado) VALUES (?, ?, ?, ?)");
            $crearReserva->bind_param("iiis", $id_usuario, $id_turno, $id_metodo_de_pago, $estado);
            if (!$crearReserva->execute()) {
                throw new RuntimeException('No se pudo crear la reserva.');
            }
            $idReservaCreada = (int) $conexion->insert_id;

            $conexion->commit();
            return 'reservada';
        } catch (Throwable $error) {
            $conexion->rollback();
            error_log('No se pudo registrar la reserva: ' . $error->getMessage());
            return 'error';
        }
    }

    // Actualiza los datos de una reserva existente.
    public function actualizar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE reservas SET id_usuario = ?, id_turno = ?, id_metodo_de_pago = ?, estado = ? WHERE id_reserva = ?");
        $preparacion->bind_param("iiisi", $this->id_usuario, $this->id_turno, $this->id_metodo_de_pago, $this->estado, $this->id_reserva);
        return $preparacion->execute();
    }

    // Cancela la reserva cambiando el estado y conserva el historial del cliente.
    public function eliminar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE reservas SET estado = 'Cancelada' WHERE id_reserva = ?");
        $preparacion->bind_param("i", $this->id_reserva);
        return $preparacion->execute();
    }

    // Busca una reserva y devuelve el resultado como un objeto Reserva.
    public static function obtenerPorId($id_reserva)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM reservas WHERE id_reserva = ?");
        $preparacion->bind_param("i", $id_reserva);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Reserva::class);
    }

    // Obtiene todas las reservas como objetos Reserva.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM reservas");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $reservas = [];
        while ($reserva = $resultadoDeLaBusqueda->fetch_object(Reserva::class)) {
            array_push($reservas, $reserva);
        }
        return $reservas;
    }

    // Devuelve el usuario propietario de la reserva.
    public function usuario()
    {
        return Usuario::obtenerPorId($this->id_usuario);
    }

    // Devuelve el turno reservado.
    public function turno()
    {
        return Turno::obtenerPorId($this->id_turno);
    }

    // Devuelve el método de pago elegido para la reserva.
    public function metodoDePago()
    {
        return MetodoDePago::obtenerPorId($this->id_metodo_de_pago);
    }
}

