<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de clientes</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>
    <main>
        <h1>Listado de clientes</h1>

        <?php if (isset($mensaje)) { ?>
            <p class="mensaje">
                <?php echo htmlspecialchars($mensaje); ?>
            </p>
        <?php } ?>

        <table>
            <tr>
                <th>Nombre</th>
                <th>Apellidos</th>
                <th>Acciones</th>
            </tr>

            <?php while ($row = $resultado3->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['apellidos']); ?></td>
                    <td>
                        <div class="acciones">

                            <!-- FORMULARIO EDITAR -->
                            <form action="index.php" method="GET">
                                <input type="hidden" name="accion" value="editarCliente">
                                <input type="hidden" name="dni" value="<?php echo htmlspecialchars($row['dni']); ?>">
                                <button type="submit">Editar</button>
                            </form>

                            <!-- FORMULARIO ELIMINAR: SOLO ADMINISTRADOR -->
                            <?php if ($_SESSION["tipo"] === "administrador") { ?>

                                <form action="index.php" method="POST">
                                    <input type="hidden" name="accion" value="eliminarCliente">
                                    <input type="hidden" name="dni" value="<?php echo htmlspecialchars($row['dni']); ?>">
                                    <button type="submit">Eliminar</button>
                                </form>

                            <?php } ?>

                        </div>
                    </td>
                </tr>
            <?php } ?>
        </table>

        <!-- FORMULARIO INSERTAR -->
        <form action="index.php" method="POST">
            <input type="hidden" name="accion" value="insertarCliente">
            <button type="submit">Añadir cliente</button>
        </form>



        <a href="index.php">Volver al menú</a>

    </main>
</body>

</html>