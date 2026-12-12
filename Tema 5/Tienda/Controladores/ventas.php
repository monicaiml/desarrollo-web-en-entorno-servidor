<?php

session_start();

// Comprobar que ha iniciado sesión
if (!isset($_SESSION["nombre"])) {
    header("Location: index.php?accion=login");
    exit();
}

require_once(__DIR__ . "/../Modelos/connect.php");
require_once(__DIR__ . "/../Modelos/ventas.php");

$miconexion = conexionBD::conectar();

$producto = $_GET['idProd'] ?? null; //obtiene el id del producto seleccionado en el menu

$venta = new Venta($miconexion);
$resultado = $venta->listarventas($producto);

require_once(__DIR__ . "/../Vistas/ventas.php");
