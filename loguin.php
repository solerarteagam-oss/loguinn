<!DOCTYPE html>
<html>
<head>
    <title>Iniciar Sesión</title>
</head>
<body>

<h1>Login</h1>

<form action="validar_login.php" method="POST">

    <label>Correo:</label><br>
    <input type="email" name="correo" required><br><br>

    <label>Usuario:</label><br>
    <input type="text" name="usuario" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="contraseña" required><br><br>

    <input type="submit" value="Ingresar">

</form>

<br>

<a href="register.php">Registrarse</a>

</body>
</html>