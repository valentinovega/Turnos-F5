<?php

// Se incluyen la conexión y el modelo de las reservas asociadas.
require_once __DIR__ . '/Conexion.php';
require_once __DIR__ . '/Reserva.php';

// El modelo MetodoDePago representa la tabla metodos_de_pago.
class MetodoDePago extends Conexion
{
    // Atributos que corresponden con las columnas de la tabla metodos_de_pago.
    public $id_metodo_de_pago, $tipo;

    // Agrega una opción al catálogo de métodos de pago.
    public function crear()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "INSERT INTO metodos_de_pago (tipo) VALUES (?)");
        $preparacion->bind_param("s", $this->tipo);
        return $preparacion->execute();
    }

    // Cambia la descripción de un método de pago existente.
    public function actualizar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "UPDATE metodos_de_pago SET tipo = ? WHERE id_metodo_de_pago = ?");
        $preparacion->bind_param("si", $this->tipo, $this->id_metodo_de_pago);
        return $preparacion->execute();
    }

    // Elimina un método solo si la base lo permite por sus reservas relacionadas.
    public function eliminar()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "DELETE FROM metodos_de_pago WHERE id_metodo_de_pago = ?");
        $preparacion->bind_param("i", $this->id_metodo_de_pago);
        return $preparacion->execute();
    }

    // Busca un método de pago y lo devuelve como un objeto MetodoDePago.
    public static function obtenerPorId($id_metodo_de_pago)
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM metodos_de_pago WHERE id_metodo_de_pago = ?");
        $preparacion->bind_param("i", $id_metodo_de_pago);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        return $resultadoDeLaBusqueda->fetch_object(MetodoDePago::class);
    }

    // Obtiene todos los métodos de pago como objetos MetodoDePago.
    public static function obtenerTodos()
    {
        $conexionAMysql = new Conexion();
        $conexionAMysql->conectar();
        $preparacion = mysqli_prepare($conexionAMysql->conexion, "SELECT * FROM metodos_de_pago");
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();
        $metodosDePago = [];
        while ($metodoDePago = $resultadoDeLaBusqueda->fetch_object(MetodoDePago::class)) {
            array_push($metodosDePago, $metodoDePago);
        }
        return $metodosDePago;
    }

    // Devuelve las reservas que usan este método de pago.
    public function reservas()
    {
        $this->conectar();
        $preparacion = mysqli_prepare($this->conexion, "SELECT * FROM reservas WHERE id_metodo_de_pago = ?");
        $preparacion->bind_param("i", $this->id_metodo_de_pago);
        $preparacion->execute();
        $resultadoDeLaBusqueda = $preparacion->get_result();

        $reservas = [];
        while ($reserva = $resultadoDeLaBusqueda->fetch_object(Reserva::class)) {
            array_push($reservas, $reserva);
        }
        return $reservas;
    }
}
