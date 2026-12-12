<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tienda</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <h1>Iniciar sesión</h1>

    <form action="index.php?accion=login" method="POST">

        <label>Usuario:</label>
        <input type="text" name="usuario"
            value="<?= htmlspecialchars($usuario ?? $_COOKIE["recordar"] ?? "") ?>" required>
        <!--si existe la cookie y no ha caducado, aparece automáticamente el nombre del usuario en el campo-->

        <br><br>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <br><br>

        <label>Recuérdame</label>
        <input type="checkbox" name="remember">

        <br><br>

        <button type="submit" name="enviar">Iniciar sesión</button>

    </form>
    <p><?= htmlspecialchars($error ?? '') ?></p>

</body>

</html>