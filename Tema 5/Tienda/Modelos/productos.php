<?php

class Producto
{
    private int $idProd;
    private string $nombre;
    private string $descripcion;
    private float $precio;
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    public function getIdProd()
    {
        return $this->idProd;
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

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion)
    {
        $this->descripcion = $descripcion;
        return $this;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    public function setPrecio(float $precio)
    {
        $this->precio = $precio;
        return $this;
    }

    public function seleccionarProductos()
    {
        $consulta = $this->conexion->prepare("SELECT * FROM productos ORDER BY nombre ASC");
        $consulta->execute();

        $resultado = $consulta->get_result();

        $consulta->close();
        return $resultado;
    }

    public function insertarproducto($nombre, $descripcion, $precio)
    {
        try {
            $consulta = $this->conexion->prepare(
                "INSERT INTO productos (nombre,descripcion,precio)
                VALUES (?,?,?)"
            );

            $consulta->bind_param("ssd", $nombre, $descripcion, $precio);

            $nuevoproducto = $consulta->execute();

            $consulta->close();

            return $nuevoproducto;
        } catch (mysqli_sql_exception $e) {
            return false;
        }
        //idProd es autoincremental
    }
}
