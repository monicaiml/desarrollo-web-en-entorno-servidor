<?php

class Venta
{
    private int $idVenta;
    private int $idProd;
    private string $dni;
    private int $cantidad;
    private string $fecha;
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    public function getIdVenta()
    {
        return $this->idVenta;
    }



    public function getIdProd()
    {
        return $this->idProd;
    }

    public function setIdProd(int $idProd)
    {
        $this->idProd = $idProd;
        return $this;
    }

    public function getDni()
    {
        return $this->dni;
    }

    public function setDni(string $dni)
    {
        $this->dni = $dni;
        return $this;
    }

    public function getCantidad()
    {
        return $this->cantidad;
    }

    public function setCantidad(int $cantidad)
    {
        $this->cantidad = $cantidad;
        return $this;
    }

    public function getFecha()
    {
        return $this->fecha;
    }

    public function setFecha(string $fecha)
    {
        $this->fecha = $fecha;
        return $this;
    }

    public function listarventas($producto)
    {
        $consulta = $this->conexion->prepare("SELECT productos.nombre AS producto,
        clientes.nombre AS cliente,ventas.cantidad,ventas.fecha 
        FROM ventas 
        INNER JOIN clientes ON clientes.dni = ventas.dni 
        INNER JOIN productos ON ventas.idProd=productos.idProd
        WHERE ventas.idProd = ?
        ORDER BY clientes.nombre ASC, ventas.fecha DESC");

        $consulta->bind_param("i", $producto);

        $consulta->execute();

        $resultado2 = $consulta->get_result();
        $consulta->close();

        return $resultado2;
    }
}
