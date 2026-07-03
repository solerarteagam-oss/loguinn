<?php

include("conexion.php");

$correo = $_POST['correo'];
$usuario = $_POST['usuario'];
$contraseña = $_POST['contraseña'];
$genero = $_POST['genero'];
$edad = $_POST['edad'];

$sql = "INSERT INTO usuarios
(correo, usuario, contraseña, genero, edad)
VALUES
('$correo','$usuario','$contraseña','$genero','$edad')";

if(mysqli_query($conexion,$sql)){
    header("Location: login.php");
}else{
    echo "Error al registrar";
}

?>