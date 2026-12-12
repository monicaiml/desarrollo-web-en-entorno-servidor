
<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$accion = $_GET["accion"] ?? $_POST["accion"] ?? "menu";
//al interactuar con la app
$rutas = [
    "menu" => "Controladores/menu.php",
    "ventas" => "Controladores/ventas.php",
    "clientes" => "Controladores/clientes.php",
    "editarCliente" => "Controladores/editarCliente.php",
    "actualizarCliente" => "Controladores/clientes.php",
    "eliminarCliente" => "Controladores/clientes.php",
    "insertarCliente" => "Controladores/clientes.php",
    "login" => "Controladores/login.php",
    "logout" => "Controladores/logout.php",
    "insertarProducto" => "Controladores/menu.php",

];

if (isset($rutas[$accion])) {
    require_once(__DIR__ . "/" . $rutas[$accion]);
} else {
    require_once(__DIR__ . "/Controladores/menu.php");
}

?>