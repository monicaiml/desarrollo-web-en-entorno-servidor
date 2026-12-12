<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú de Productos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Tienda</h1>
        <h2>Selecciona un producto</h2>

        <form action="index.php" method="GET">

            <select name="idProd">
                <?php while ($row = $resultado->fetch_assoc()) { ?>
                    <option value="<?php echo $row['idProd']; ?>">
                        <?php echo htmlspecialchars($row['nombre']); ?>
                    </option>
                <?php } ?>
            </select>

            <input type="hidden" name="accion" value="ventas">

            <button type="submit">Ver ventas</button>

        </form>

        <?php if ($_SESSION["tipo"] === "administrador") { ?>

            <h2>Clientes</h2>

            <p>
                <a href="index.php?accion=clientes">
                    Gestionar clientes
                </a>
            </p>

            <h2>Productos</h2>

            <p>
                <a href="index.php?accion=insertarProducto">
                    Gestionar productos
                </a>
            </p>

        <?php } ?>

        <p>
            <a href="index.php?accion=logout">Cerrar sesión</a>
        </p>

    </main>
</body>

</html>