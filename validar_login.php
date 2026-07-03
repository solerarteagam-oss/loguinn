<?php

session_start();
include("conexion.php");

$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];

$sql = "SELECT * FROM usuarios
        WHERE correo='$correo'
        AND usuario='$usuario'
        AND contraseña='$contraseña'";

$resultado = mysqli_query($conexion,$sql);

if(mysqli_num_rows($resultado) > 0){

    $_SESSION['usuario'] = $usuario;

    header("Location: dashboard.php");
    exit();

}else{

    echo "Datos incorrectos";
}

?>