<?php

// Se incluyen la conexión y el modelo de los turnos de cancha.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Turno.php';

// El modelo Cancha representa la tabla canchas.
class Cancha extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla canchas.
    public $id_cancha, $nombre, $tipo, $estado;

    // Inserta una cancha con su nombre, tipo y estado.
    public function crear()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "INSERT INTO canchas (nombre, tipo, estado) VALUES (?, ?, ?)");
        $preparacion->bind_param("sss", $this->nombre, $this->tipo, $this->estado);
        return $preparacion->execute();
    }

    // Actualiza los datos de una cancha existente.
    public function actualizar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE canchas SET nombre = ?, tipo = ?, estado = ? WHERE id_cancha = ?");
        $preparacion->bind_param("sssi", $this->nombre, $this->tipo, $this->estado, $this->id_cancha);
        return $preparacion->execute();
    }

    // Elimina una cancha por su clave primaria.
    public function eliminar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "DELETE FROM canchas WHERE id_cancha = ?");
        $preparacion->bind_param("i", $this->id_cancha);
        return $preparacion->execute();
    }

    // Busca una cancha y devuelve el resultado como un objeto Cancha.
    public static function obtenerPorId($id_cancha)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM canchas WHERE id_cancha = ?");
        $preparacion->bind_param("i", $id_cancha);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(Cancha::class);
    }

    // Obtiene todas las canchas como objetos Cancha.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM canchas");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $canchas = [];
        while ($cancha = $resultadoDeLaBusqueda->fetch_object(Cancha::class)) {
            array_push($canchas, $cancha);
        }
        return $canchas;
    }

    // Devuelve los turnos asociados a esta cancha: Cancha tiene muchos Turnos.
    public function turnos()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT * FROM turnos WHERE id_cancha = ?");
        $preparacion->bind_param("i", $this->id_cancha);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $turnos = [];
        while ($turno = $resultadoDeLaBusqueda->fetch_object(Turno::class)) {
            array_push($turnos, $turno);
        }
        return $turnos;
    }
}

