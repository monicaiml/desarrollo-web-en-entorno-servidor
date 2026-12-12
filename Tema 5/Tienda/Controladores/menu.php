<?php
//el codigo se ejecuta en orden

session_start();

if (!isset($_SESSION["nombre"])) {
    header("Location: index.php?accion=login");
    exit();
}

require_once(__DIR__ . "/../Modelos/connect.php");
require_once(__DIR__ . "/../Modelos/productos.php");

$miconexion = conexionBD::conectar();

$producto = new Producto($miconexion);

// Recoger la acción
$accion = $_GET['accion'] ?? null;

if ($accion === "insertarProducto") {

    if (!isset($_POST['nombre'], $_POST['descripcion'], $_POST['precio'])) {
        require_once(__DIR__ . "/../Vistas/insertarProducto.php");


        exit();
    }

    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $precio = (float)$_POST['precio'];


    $nuevoproducto = $producto->insertarproducto(
        $nombre,
        $descripcion,
        $precio
    );

    if ($nuevoproducto) {
        $mensaje = "Producto insertado correctamente.";
    } else {
        $mensaje = "Error al insertar el producto.";
    }

    require_once(__DIR__ . "/../Vistas/insertarProducto.php");
    exit();
}
$resultado = $producto->seleccionarProductos();

//Crear Producto, pasar conexión al constructor  y llamar a su método.

require_once(__DIR__ . "/../Vistas/menu.php");
