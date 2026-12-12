
<?php

session_start();

require_once(__DIR__ . "/../Modelos/connect.php");
require_once(__DIR__ . "/../Modelos/login.php");

$error = "";


// Si ya tiene sesión abierta, redirige al menú
if (isset($_SESSION["nombre"])) {
    header("Location: index.php?accion=menu");
    exit();
}

if (isset($_POST["enviar"])) {

    //recibe datos
    $usuario = trim($_POST["usuario"] ?? "");
    $password = $_POST["password"] ?? "";

    $miconexion = conexionBD::conectar();

    $usuario1 = new Login($miconexion);

    $usuarioEncontrado = $usuario1->comprobarUsuario($usuario, $password);
    //el metodo comprueba si credenciales son correctas 
    if ($usuarioEncontrado) {

        // Comprobar si ha marcado Recuérdame
        if (isset($_POST["remember"])) {
            setcookie("recordar", $usuario, time() + 1800);
        }
        //crar sesiones para guardar los datos recibidos
        $_SESSION["nombre"] = $usuarioEncontrado["usuario"];
        $_SESSION["tipo"] = $usuarioEncontrado["rol"];

        header("Location: index.php?accion=menu");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
        //ejecuta Vistas/login
    }
}

require_once(__DIR__ . "/../Vistas/login.php");
/*la primera vez que entra el usuario, no cumple los if y se ejecuta 
Vistas/login, formulario vacio */
