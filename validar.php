<?php
session_start();
include('conexion.php');

$user = mysqli_real_escape_string($conexion, $_POST['usuario']);
$pass = mysqli_real_escape_string($conexion, $_POST['password']);

// Buscamos al usuario en la BD
$consulta = "SELECT * FROM usuarios WHERE usuario = '$user' AND password = '$pass'";
$resultado = mysqli_query($conexion, $consulta);

if (mysqli_num_rows($resultado) > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    $_SESSION['rol'] = $fila['rol'];
    $_SESSION['usuario'] = $fila['usuario'];

    // Redirección según rol
    if ($_SESSION['rol'] == 'admin') header("Location: admin.php");
    elseif ($_SESSION['rol'] == 'vendedor') header("Location: vendedor.php");
    else header("Location: cliente.php");
} else {
    echo "<script>alert('Datos incorrectos'); window.location='index.php';</script>";
}
?>