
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

$accion = $_GET['accion'] ?? $_POST['accion'] ?? null;

$cliente = new Cliente($miconexion);

if ($accion === "actualizarCliente") {

    $nombre = $_POST['nombre'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $dni = $_POST['dni'] ?? '';

    // Validar campos obligatorios
    if (
        empty(trim($nombre)) ||
        empty(trim($dni)) ||
        empty(trim($apellidos))
    ) {
        $mensaje = "El nombre, DNI y apellidos son obligatorios.";

        $datoscliente = $cliente->obtenercliente($dni);

        require_once(__DIR__ . "/../Vistas/editarCliente.php");
        exit();
    } elseif (strlen($dni) != 9) {

        $mensaje = "El DNI debe tener 9 caracteres.";

        $datoscliente = $cliente->obtenercliente($dni);

        require_once(__DIR__ . "/../Vistas/editarCliente.php");
        exit();
    }

    // Actualizar cliente
    $clientemodificado = $cliente->actualizarcliente(
        $dni,
        $nombre,
        $apellidos,
        $direccion
    );

    if ($clientemodificado) {
        $mensaje = "Cliente actualizado correctamente.";
    } else {

        $mensaje = "Error al actualizar el cliente.";

        $datoscliente = $cliente->obtenercliente($dni);

        require_once(__DIR__ . "/../Vistas/editarCliente.php");
        exit();
    }
} else if ($accion === "eliminarCliente") {

    // Solo el administrador puede eliminar
    if ($_SESSION["tipo"] !== "administrador") {
        header("Location: index.php?accion=clientes");
        exit();
    }

    $dni = $_POST['dni'] ?? null;

    $clienteeliminado = $cliente->eliminarcliente($dni);

    if ($clienteeliminado) {
        $mensaje = "Cliente eliminado correctamente.";
    } else {
        $mensaje = "No se puede eliminar este cliente porque tiene ventas asociadas.";
    }
} else if ($accion === "insertarCliente") {

    if (!isset($_POST['dni'])) {
        require_once(__DIR__ . "/../Vistas/insertarCliente.php");
        exit;
    }

    $nombre = $_POST['nombre'] ?? '';
    $apellidos = $_POST['apellidos'] ?? '';
    $direccion = $_POST['direccion'] ?? '';
    $dni = $_POST['dni'] ?? '';

    // Validar campos obligatorios
    if (
        empty(trim($nombre)) ||
        empty(trim($dni)) ||
        empty(trim($apellidos))
    ) {

        $mensaje = "El nombre, DNI y apellidos son obligatorios.";

        require_once(__DIR__ . "/../Vistas/insertarCliente.php");
        exit();
    } elseif (strlen($dni) != 9) {

        $mensaje = "El DNI debe tener 9 caracteres.";

        require_once(__DIR__ . "/../Vistas/insertarCliente.php");
        exit();
    }

    // Insertar cliente
    $nuevocliente = $cliente->insertarcliente(
        $dni,
        $nombre,
        $apellidos,
        $direccion
    );

    if ($nuevocliente) {
        $mensaje = "Cliente insertado correctamente.";
    } else {
        $mensaje = "Error al insertar el cliente.";

        require_once(__DIR__ . "/../Vistas/insertarCliente.php");
        exit();
    }
}

$resultado3 = $cliente->listarclientes();

require_once(__DIR__ . "/../Vistas/clientes.php");

?>

