<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Insertar Producto</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Insertar nuevo producto</h1>

        <form action="index.php?accion=insertarProducto" method="POST">

            <!--idProd es autoincremental, no hace flta pedirlo-->
            <div>
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre"
                    value="<?= htmlspecialchars($nombre ?? '') ?>" required>
            </div>

            <div>
                <label for="descripcion">Descripcion:</label>

                <input type="text" id="descripcion" name="descripcion"
                    value="<?= htmlspecialchars($descripcion ?? '') ?>">
            </div>
            <label for="precio">Precio:</label>
            <input type="text" id="precio" name="precio"
                value="<?= htmlspecialchars($precio ?? '') ?>">


            <button type="submit">Insertar producto</button>

        </form>
        <p><?= htmlspecialchars($mensaje ?? '') ?></p>
        <a href="index.php">Volver al menú</a>
    </main>
</body>

</html>