<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario modificar datos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Formulario de modificación de datos</h1>
        <p><?= htmlspecialchars($mensaje ?? '') ?></p>

        <?php
        $datos = $datoscliente->fetch_assoc(); //recorre los campos del cliente
        ?>

        <!-- Los values usarán esos datos -->
        <form action="index.php?accion=actualizarCliente" method="POST">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre"
                value="<?= htmlspecialchars($nombre ?? $datos['nombre'] ?? '') ?>" required>
            <!-- El controlador editarcliente tiene todos los datos del cliente -->


            <label for="apellidos">Apellidos:</label>
            <input type="text" id="apellidos" name="apellidos" value="<?= htmlspecialchars($apellidos ?? $datos['apellidos'] ?? '') ?>" required>

            <label for="direccion">Dirección:</label>
            <input type="text" id="direccion" name="direccion" value="<?= htmlspecialchars($direccion ?? $datos['direccion'] ?? '') ?>">

            <!-- La dirección puede ser NULL según la base de datos -->


            <input type="hidden" name="dni"
                value="<?= htmlspecialchars($dni ?? $datos['dni'] ?? '') ?>">

            <button type="submit">Guardar cambios</button>
        </form>
    </main>

</body>

</html>