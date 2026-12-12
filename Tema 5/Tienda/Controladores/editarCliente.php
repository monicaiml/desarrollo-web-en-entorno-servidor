<?php

session_start();

// Comprobar que ha iniciado sesión
if (!isset($_SESSION["nombre"])) {
    header("Location: index.php?accion=login");
    exit();
}
require_once(__DIR__ . "/../Modelos/connect.php");
require_once(__DIR__ . "/../Modelos/clientes.php");

$miconexion = conexionBD::conectar();

$dni = $_GET['dni'] ?? null;
$cliente = new Cliente($miconexion);
$datoscliente = $cliente->obtenercliente($dni);

require_once(__DIR__ . "/../Vistas/editarCliente.php");

//controlador editarCliente y clientes-> Cada controlador crea su propio objeto Cliente, aunque ambos trabajan con el mismo cliente de la base de datos