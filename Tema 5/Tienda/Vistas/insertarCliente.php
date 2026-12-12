<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Insertar Cliente</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Insertar nuevo cliente</h1>

        <form action="index.php?accion=insertarCliente" method="POST">

            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre"
                    value="<?= htmlspecialchars($nombre ?? '') ?>" required>
            </div>

            <div>
                <label for="apellidos">Apellidos:</label>

                <input type="text" id="apellidos" name="apellidos"
                    value="<?= htmlspecialchars($apellidos ?? '') ?>" required>
            </div>

            <div>
                <label for="direccion">Dirección:</label>
                <input type="text" id="direccion" name="direccion"
                    value="<?= htmlspecialchars($direccion ?? '') ?>">
            </div>

            <div>
                <label for="dni">DNI:</label>

                <input type="text" id="dni" name="dni" value="<?= htmlspecialchars($dni ?? '') ?>" required>
            </div>

            <button type="submit">Insertar cliente</button>

        </form>
        <p><?= htmlspecialchars($mensaje ?? '') ?></p>
        <a href="index.php?accion=clientes">Volver a clientes</a>
    </main>
</body>

</html>