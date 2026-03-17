<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="estilos.css">
    <title>Login - Componentes ITVO</title>
</head>
<body class="login-container">
    <div class="login-box">
        <h2>Bienvenido</h2>
        <form action="validar.php" method="POST">
            <input type="text" name="usuario" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit" class="btn-admin">Ingresar</button>
        </form>
    </div>
</body>
</html>