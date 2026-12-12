<?php

class Login
{
    private int $idUsuario;
    private string $usuario;
    private string $password;
    private string $rol;
    private mysqli $conexion;

    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }



    public function getUsuario()
    {
        return $this->usuario;
    }

    public function setUsuario(string $usuario)
    {
        $this->usuario = $usuario;
        return $this;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword(string $password)
    {
        $this->password = $password;
        return $this;
    }

    public function getRol()
    {
        return $this->rol;
    }

    public function setRol(string $rol)
    {
        $this->rol = $rol;
        return $this;
    }

    public function getConexion()
    {
        return $this->conexion;
    }

    public function setConexion(mysqli $conexion)
    {
        $this->conexion = $conexion;
        return $this;
    }

    public function comprobarUsuario($usuario, $password)
    {
        $consulta = $this->conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND
      password = ?");

        $consulta->bind_param("ss", $usuario, $password);


        $consulta->execute();

        $datosusuario = $consulta->get_result();

        $usuarioEncontrado = $datosusuario->fetch_assoc();
        //sesiones del controlador son array
        //si no encuentra ninguna fila devuelve null

        $consulta->close();
        return $usuarioEncontrado;
    }
}
