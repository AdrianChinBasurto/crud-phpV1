<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Transporte Escolar</title>
</head>
<body>

<h2>Inicio de Sesión</h2>

<form action="process_login.php" method="POST">
    <label>Usuario MySQL:</label>
    <input type="text" name="username" required>

    <br><br>

    <label>Contraseña:</label>
    <input type="password" name="password" required>

    <br><br>

    <button type="submit">Ingresar</button>
</form>

</body>
</html>
