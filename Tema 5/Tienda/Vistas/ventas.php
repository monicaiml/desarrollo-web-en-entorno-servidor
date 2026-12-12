<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ventas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Listado de ventas</h1>

        <table>
            <tr>
                <th>Producto</th>
                <th>Cliente</th>
                <th>Cantidad</th>
                <th>Fecha</th>
            </tr>

            <?php
            while ($row = $resultado->fetch_assoc()) {
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['producto']); ?></td>
                    <td><?php echo htmlspecialchars($row['cliente']); ?></td>
                    <td><?php echo htmlspecialchars($row['cantidad']); ?></td>
                    <td><?php echo htmlspecialchars($row['fecha']); ?></td>
                </tr>
            <?php
            }
            ?>
        </table>

        <a href="index.php">Volver al menú</a>




    </main>
</body>

</html>