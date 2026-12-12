
<?php
class conexionBD
{
    public static function conectar()
    {
        $config = require(__DIR__ . "/config.local.php");

        try {
            $conexion = new mysqli(
                $config["hostname"],
                $config["user"],
                $config["password"],
                $config["database"]
            );

            $conexion->set_charset("utf8mb4");

            return $conexion;
        } catch (mysqli_sql_exception $error) {
            echo "Error al conectar con la base de datos.";
            die();
        }
    }

    public static function cerrar($conexion)
    {
        $conexion->close();
    }
}
?>