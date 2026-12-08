<?php

class Conexion
{ 
    private $host = "127.0.0.1";
    private $user = "root";
    private $password = "";
    private $database = "proyectofinal";
    public $conexion;

    // Abre la conexión con la base local y configura texto español/Unicode.
    public function conectar(){
        $this->conexion = mysqli_connect($this->host, $this->user, $this->password, $this->database);
        mysqli_set_charset($this->conexion, "utf8mb4");
    }

}
