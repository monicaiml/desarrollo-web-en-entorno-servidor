<?php

class Cliente
{
    private string $dni;
    private string $nombre;
    private string $apellidos;
    private string $direccion;
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    { //los parametros llegan del controlador clientes
        $this->conexion = $conexion;
    }

    /*Al no utilizar DAO y tener las operaciones CRUD en metodos dentro de la clase, guardo la conexión en el constructor
    para no tener que pasarla a cada método.
    El resto de parámetros se pasan directamente a cada método desde el controlador.
    También se puede prescindir del constructor y pasar la conexión como parámetro a cada método.
    */

    public function getDni()
    {
        return $this->dni;
    }


    public function getNombre()
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre)
    {
        $this->nombre = $nombre;
        return $this;
    }

    public function getApellidos(): string
    {
        return $this->apellidos;
    }

    public function setApellidos(string $apellidos)
    {
        $this->apellidos = $apellidos;
        return $this;
    }

    public function getDireccion()
    {
        return $this->direccion;
    }

    public function setDireccion(string $direccion)
    {
        $this->direccion = $direccion;
        return $this;
    }

    public function listarclientes()
    {
        $consulta = $this->conexion->prepare("SELECT clientes.dni, clientes.nombre, clientes.apellidos
        FROM clientes
        ORDER BY clientes.apellidos ASC, clientes.nombre ASC");
        $consulta->execute();

        $resultado3 = $consulta->get_result();

        $consulta->close();

        return $resultado3;
    }

    // Obtener los datos de un cliente concreto mediante su DNI.
    public function obtenercliente($cliente)

    {
        $consulta = $this->conexion->prepare("SELECT clientes.dni, clientes.nombre,
        clientes.apellidos, clientes.direccion FROM clientes
        WHERE dni=?"); //todos los campos para que el formulario muestre los datos originales

        $consulta->bind_param("s", $cliente);

        $consulta->execute();
        $datoscliente = $consulta->get_result();

        $consulta->close();
        return $datoscliente;
    }

    public function actualizarcliente($dni, $nombre, $apellidos, $direccion)
    {
        $consulta = $this->conexion->prepare("UPDATE clientes SET nombre=?, apellidos=?, direccion=? WHERE dni=?");

        $consulta->bind_param("ssss", $nombre, $apellidos, $direccion, $dni);

        $clientemodificado = $consulta->execute();
        //execute() siempre devuelve boolean

        $consulta->close();

        return $clientemodificado;
    }

    public function eliminarcliente($dni)
    {

        try {

            $this->conexion->begin_transaction();
            $consulta = $this->conexion->prepare("DELETE FROM clientes WHERE dni=?");

            $consulta->bind_param("s", $dni);

            $clienteeliminado = $consulta->execute();

            $consulta->close();



            $this->conexion->commit();
        } catch (mysqli_sql_exception $e) {
            $this->conexion->rollback();
            return false;
        }
        return $clienteeliminado;
    }

    public function insertarcliente($dni, $nombre, $apellidos, $direccion)
    {
        try {
            $consulta = $this->conexion->prepare(
                "INSERT INTO clientes (dni,nombre,apellidos,direccion)
                VALUES (?,?,?,?)"
            );

            $consulta->bind_param("ssss", $dni, $nombre, $apellidos, $direccion);

            $nuevocliente = $consulta->execute();

            $consulta->close();

            return $nuevocliente;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
    }
}
