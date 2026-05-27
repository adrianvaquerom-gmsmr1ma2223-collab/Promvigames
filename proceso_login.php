<?php
session_start();
include "conexion.php";

$email = $_POST['email'];
$pass = $_POST['pass'];

$sql = "SELECT * FROM usuarios WHERE email='$email'";
$result = $conexion->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    if (password_verify($pass, $user['password_hash'])) {
        $_SESSION['user'] = $user['nombre'];
        header("Location: index.php");
    } else {
        echo "Contraseña incorrecta";
    }

} else {
    echo "Usuario no existe";
}
?>